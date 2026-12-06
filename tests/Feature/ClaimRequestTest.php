<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimRequestTest extends TestCase
{
    use RefreshDatabase;

    private function listingFor(User $poster): Listing
    {
        return $poster->listings()->create([
            'title' => 'Flattened boxes',
            'category' => 'paper',
            'quantity_value' => 5,
            'quantity_unit' => 'kg',
            'condition' => 'Good',
            'location' => 'Purok 4',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);
    }

    public function test_requesting_a_listing_waits_for_poster_approval(): void
    {
        $poster = User::factory()->create();
        $requester = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($requester)
            ->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')])
            ->assertSessionHas('status');

        $listing->refresh();
        $this->assertSame('requested', $listing->status);
        $this->assertSame($requester->id, $listing->claimed_by);
    }

    public function test_a_second_request_is_refused_with_a_friendly_error(): void
    {
        $poster = User::factory()->create();
        $first = User::factory()->create();
        $second = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($first)->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')]);
        $this->actingAs($second)->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')])
            ->assertSessionHas('error');

        $this->assertSame($first->id, $listing->refresh()->claimed_by);
    }

    public function test_only_the_poster_can_accept_or_decline(): void
    {
        $poster = User::factory()->create();
        $requester = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($requester)->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')]);

        $this->actingAs($requester)->post(route('listings.accept', $listing))->assertForbidden();
        $this->actingAs($requester)->post(route('listings.decline', $listing))->assertForbidden();
    }

    public function test_poster_accepts_and_the_item_becomes_claimed(): void
    {
        $poster = User::factory()->create();
        $requester = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($requester)->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')]);
        $this->actingAs($poster)->post(route('listings.accept', $listing))->assertSessionHas('status');

        $this->assertSame('claimed', $listing->refresh()->status);
    }

    public function test_poster_declines_and_the_item_returns_to_the_board(): void
    {
        $poster = User::factory()->create();
        $requester = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($requester)->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')]);
        $this->actingAs($poster)->post(route('listings.decline', $listing));

        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->claimed_by);
        $this->assertNull($listing->scheduled_pickup_at);
    }

    public function test_a_past_pickup_time_is_rejected(): void
    {
        $poster = User::factory()->create();
        $requester = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($requester)
            ->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->subDay()->format('Y-m-d\TH:i')])
            ->assertSessionHasErrors('scheduled_pickup_at');

        $this->assertSame('available', $listing->refresh()->status);
    }

    public function test_owner_cannot_claim_their_own_listing(): void
    {
        $poster = User::factory()->create();
        $listing = $this->listingFor($poster);

        $this->actingAs($poster)
            ->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')])
            ->assertForbidden();

        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->claimed_by);
    }

    public function test_accepting_a_request_whose_account_was_deleted_returns_the_item_to_the_board(): void
    {
        $poster = User::factory()->create();
        $listing = $this->listingFor($poster);

        // claimed_by is nullOnDelete, so a deleted requester leaves a request with no user.
        $listing->update([
            'status' => 'requested',
            'claimed_by' => null,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.accept', $listing))
            ->assertSessionHas('error');

        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->claimed_by);
    }

    public function test_completing_a_claim_whose_account_was_deleted_returns_conflict(): void
    {
        $poster = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => null,
            'claimed_at' => now(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertStatus(409);

        $this->assertSame('claimed', $listing->refresh()->status);
    }

    public function test_poster_cannot_complete_until_the_claimer_confirms_pickup(): void
    {
        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertStatus(409);

        $this->assertSame('claimed', $listing->refresh()->status);
    }

    public function test_claimer_confirms_pickup_and_poster_can_then_complete(): void
    {
        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($claimer)
            ->post(route('listings.confirm-pickup', $listing))
            ->assertSessionHas('status');

        $this->assertNotNull($listing->refresh()->claimer_confirmed_pickup_at);

        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertSessionHas('status');

        $this->assertSame('completed', $listing->refresh()->status);
    }

    public function test_only_the_claimer_can_confirm_pickup(): void
    {
        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $stranger = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.confirm-pickup', $listing))
            ->assertForbidden();

        $this->actingAs($stranger)
            ->post(route('listings.confirm-pickup', $listing))
            ->assertForbidden();

        $this->assertNull($listing->refresh()->claimer_confirmed_pickup_at);
    }

    public function test_poster_release_returns_the_item_to_the_board(): void
    {
        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
            'claimer_confirmed_pickup_at' => now(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.release', $listing))
            ->assertSessionHas('status');

        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->claimed_by);
        $this->assertNull($listing->claimed_at);
        $this->assertNull($listing->scheduled_pickup_at);
        $this->assertNull($listing->claimer_confirmed_pickup_at);
    }

    public function test_only_the_poster_can_release_a_claim(): void
    {
        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($claimer)
            ->post(route('listings.release', $listing))
            ->assertForbidden();

        $this->assertSame('claimed', $listing->refresh()->status);
    }

    public function test_withdrawing_a_confirmed_claim_clears_the_confirmation_for_the_next_claimer(): void
    {
        $poster = User::factory()->create();
        $firstClaimer = User::factory()->create();
        $secondClaimer = User::factory()->create();
        $listing = $this->listingFor($poster);

        $listing->update([
            'status' => 'claimed',
            'claimed_by' => $firstClaimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
            'claimer_confirmed_pickup_at' => now(),
        ]);

        $this->actingAs($firstClaimer)
            ->post(route('listings.unclaim', $listing))
            ->assertSessionHas('status');

        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->claimer_confirmed_pickup_at);

        $this->actingAs($secondClaimer)
            ->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')]);
        $this->actingAs($poster)->post(route('listings.accept', $listing));

        // The stale confirmation must not let the poster skip the new claimer.
        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertStatus(409);

        $this->assertSame('claimed', $listing->refresh()->status);
    }
}
