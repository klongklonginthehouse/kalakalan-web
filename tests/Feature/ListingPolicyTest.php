<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function createListing(User $owner, array $overrides = []): Listing
    {
        return $owner->listings()->create(array_merge([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ], $overrides));
    }

    public function test_owner_can_view_their_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertTrue($owner->can('view', $listing));
    }

    public function test_non_owner_can_view_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertTrue($other->can('view', $listing));
    }

    public function test_owner_can_update_their_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertTrue($owner->can('update', $listing));
    }

    public function test_non_owner_cannot_update_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertFalse($other->can('update', $listing));
    }

    public function test_owner_can_delete_their_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertTrue($owner->can('delete', $listing));
    }

    public function test_non_owner_cannot_delete_listing(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertFalse($other->can('delete', $listing));
    }

    public function test_user_can_claim_available_listing_not_their_own(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertTrue($claimer->can('claim', $listing));
    }

    public function test_owner_cannot_claim_their_own_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner);

        $this->assertFalse($owner->can('claim', $listing));
    }

    public function test_user_cannot_claim_unavailable_listing(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->createListing($owner, ['status' => 'claimed']);

        $this->assertFalse($claimer->can('claim', $listing));
    }

    public function test_owner_can_accept_request_on_their_listing(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->createListing($owner, [
            'status' => 'requested',
            'claimed_by' => $claimer->id,
        ]);

        $this->assertTrue($owner->can('accept', $listing));
    }

    public function test_non_owner_cannot_accept_request(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $other = User::factory()->create();
        $listing = $this->createListing($owner, [
            'status' => 'requested',
            'claimed_by' => $claimer->id,
        ]);

        $this->assertFalse($other->can('accept', $listing));
    }

    public function test_user_cannot_accept_request_on_non_requested_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner, ['status' => 'available']);

        $this->assertFalse($owner->can('accept', $listing));
    }

    public function test_owner_can_decline_request_on_their_listing(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->createListing($owner, [
            'status' => 'requested',
            'claimed_by' => $claimer->id,
        ]);

        $this->assertTrue($owner->can('decline', $listing));
    }

    public function test_user_cannot_decline_request_on_non_requested_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner, ['status' => 'available']);

        $this->assertFalse($owner->can('decline', $listing));
    }

    public function test_owner_can_complete_claimed_listing(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $this->createListing($owner, [
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
        ]);

        $this->assertTrue($owner->can('complete', $listing));
    }

    public function test_user_cannot_complete_non_claimed_listing(): void
    {
        $owner = User::factory()->create();
        $listing = $this->createListing($owner, ['status' => 'available']);

        $this->assertFalse($owner->can('complete', $listing));
    }

    public function test_non_owner_cannot_complete_listing(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $other = User::factory()->create();
        $listing = $this->createListing($owner, [
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
        ]);

        $this->assertFalse($other->can('complete', $listing));
    }
}
