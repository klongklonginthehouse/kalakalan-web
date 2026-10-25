<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingEditDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_edit_page(): void
    {
        $owner = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($owner)
            ->get(route('listings.edit', $listing))
            ->assertOk()
            ->assertSee('Edit listing');
    }

    public function test_owner_can_update_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($owner)
            ->put(route('listings.update', $listing), [
                'title' => 'Updated Title',
                'category' => 'paper',
                'quantity_value' => 2,
                'quantity_unit' => 'pcs',
                'condition' => 'Good',
                'location' => 'Test Location',
                'contact' => '0917-000-0001',
            ])
            ->assertRedirect(route('listings.index'))
            ->assertSessionHas('status');

        $this->assertEquals('Updated Title', $listing->fresh()->title);
        $this->assertEquals(2, $listing->fresh()->quantity_value);
    }

    public function test_non_owner_cannot_edit_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($other)
            ->get(route('listings.edit', $listing))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('listings.update', $listing), [
                'title' => 'Hacked',
                'category' => 'paper',
                'quantity_value' => 1,
                'quantity_unit' => 'pcs',
                'condition' => 'Good',
                'location' => 'Test Location',
                'contact' => '0917-000-0001',
            ])
            ->assertForbidden();
    }

    public function test_owner_can_delete_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($owner)
            ->delete(route('listings.destroy', $listing))
            ->assertRedirect(route('listings.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
    }

    public function test_non_owner_cannot_delete_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($other)
            ->delete(route('listings.destroy', $listing))
            ->assertForbidden();
    }

    public function test_edit_fails_when_status_is_requested(): void
    {
        $owner = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'requested',
        ]);

        $this->actingAs($owner)
            ->put(route('listings.update', $listing), [
                'title' => 'Updated Title',
                'category' => 'paper',
                'quantity_value' => 1,
                'quantity_unit' => 'pcs',
                'condition' => 'Good',
                'location' => 'Test Location',
                'contact' => '0917-000-0001',
            ])
            ->assertStatus(409);
    }

    public function test_delete_fails_when_status_is_requested(): void
    {
        $owner = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'requested',
        ]);

        $this->actingAs($owner)
            ->delete(route('listings.destroy', $listing))
            ->assertStatus(409);
    }
}