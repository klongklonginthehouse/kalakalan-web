<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingTypeTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Flattened cardboard',
            'listing_type' => 'donation',
            'category' => 'paper',
            'quantity_value' => 15,
            'quantity_unit' => 'kg',
            'condition' => 'Good',
            'location' => 'Purok 4',
            'contact' => '0917-000-0001',
        ], $overrides);
    }

    private function listingFor(User $poster, array $overrides = []): Listing
    {
        return $poster->listings()->create(array_merge([
            'title' => 'Flattened boxes',
            'listing_type' => 'donation',
            'price' => null,
            'category' => 'paper',
            'quantity_value' => 5,
            'quantity_unit' => 'kg',
            'condition' => 'Good',
            'location' => 'Purok 4',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ], $overrides));
    }

    public function test_a_donation_can_be_posted_without_a_price(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('listings.store'), $this->payload(['listing_type' => 'donation']))
            ->assertRedirect(route('listings.index'));

        $listing = Listing::firstOrFail();
        $this->assertSame('donation', $listing->listing_type);
        $this->assertNull($listing->price);
    }

    public function test_a_sale_listing_requires_a_price(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('listings.store'), $this->payload(['listing_type' => 'sale']))
            ->assertSessionHasErrors('price');

        $this->assertSame(0, Listing::count());
    }

    public function test_a_sale_listing_stores_its_price(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('listings.store'), $this->payload([
                'listing_type' => 'sale',
                'price' => 120,
            ]))
            ->assertRedirect(route('listings.index'));

        $listing = Listing::firstOrFail();
        $this->assertSame('sale', $listing->listing_type);
        $this->assertEquals(120.00, (float) $listing->price);
    }

    public function test_switching_to_a_donation_clears_the_price(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('listings.store'), $this->payload([
            'listing_type' => 'donation',
            'price' => 50,
        ]));

        $this->assertNull(Listing::firstOrFail()->price);
    }

    public function test_a_price_must_be_greater_than_zero(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('listings.store'), $this->payload([
                'listing_type' => 'sale',
                'price' => 0,
            ]))
            ->assertSessionHasErrors('price');
    }

    public function test_the_board_filters_donations_and_sales(): void
    {
        $user = User::factory()->create();
        $this->listingFor($user, ['title' => 'Free textbooks']);
        $this->listingFor($user, ['title' => 'Cardboard for sale', 'listing_type' => 'sale', 'price' => 120]);

        $this->get(route('listings.index', ['type' => 'donation', 'status' => 'all']))
            ->assertOk()
            ->assertSee('Free textbooks')
            ->assertDontSee('Cardboard for sale');

        $this->get(route('listings.index', ['type' => 'sale', 'status' => 'all']))
            ->assertOk()
            ->assertSee('Cardboard for sale')
            ->assertDontSee('Free textbooks');
    }

    public function test_the_card_shows_a_price_badge_for_sale_listings(): void
    {
        $user = User::factory()->create();
        $this->listingFor($user, ['title' => 'Cardboard for sale', 'listing_type' => 'sale', 'price' => 120]);

        $this->get(route('listings.index'))
            ->assertOk()
            ->assertSee('For sale')
            ->assertSee('₱120');
    }

    public function test_a_junk_shop_can_buy_a_sale_listing(): void
    {
        $poster = User::factory()->create(['role' => 'resident']);
        $buyer = User::factory()->create(['role' => 'junk_shop']);
        $listing = $this->listingFor($poster, ['listing_type' => 'sale', 'price' => 120]);

        $this->actingAs($buyer)
            ->post(route('listings.claim', $listing), [
                'scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHas('status');

        $listing->refresh();
        $this->assertSame('requested', $listing->status);
        $this->assertSame($buyer->id, $listing->claimed_by);
    }

    public function test_the_owner_cannot_buy_their_own_sale_listing(): void
    {
        $owner = User::factory()->create(['role' => 'junk_shop']);
        $listing = $this->listingFor($owner, ['listing_type' => 'sale', 'price' => 120]);

        $this->actingAs($owner)
            ->post(route('listings.claim', $listing), [
                'scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i'),
            ])
            ->assertForbidden();
    }

    public function test_a_sale_listing_can_be_switched_back_to_a_donation(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listingFor($owner, ['listing_type' => 'sale', 'price' => 120]);

        $this->actingAs($owner)
            ->put(route('listings.update', $listing), $this->payload([
                'listing_type' => 'donation',
                'price' => 120,
            ]))
            ->assertRedirect(route('listings.index'));

        $listing->refresh();
        $this->assertSame('donation', $listing->listing_type);
        $this->assertNull($listing->price);
    }

    public function test_the_admin_listings_csv_includes_type_and_price(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $poster = User::factory()->create();
        $this->listingFor($poster, ['listing_type' => 'sale', 'price' => 120]);

        $response = $this->actingAs($admin)->get(route('admin.export.listings'));

        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Type', $csv);
        $this->assertStringContainsString('Price', $csv);
        $this->assertStringContainsString('For sale', $csv);
        $this->assertStringContainsString('120.00', $csv);
    }
}
