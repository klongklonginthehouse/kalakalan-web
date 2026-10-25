<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_claim_request_sends_notification_to_poster(): void
    {
        Notification::fake();

        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $poster->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($claimer)
            ->post(route('listings.claim', $listing), ['scheduled_pickup_at' => now()->addDay()->format('Y-m-d\TH:i')])
            ->assertSessionHas('status');

        Notification::assertSentTo($poster, \App\Notifications\ClaimRequested::class, function ($notification) use ($listing) {
            return $notification->listing->id === $listing->id;
        });
    }

    public function test_accept_claim_sends_notification_to_claimer(): void
    {
        Notification::fake();

        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $poster->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'requested',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.accept', $listing))
            ->assertSessionHas('status');

        Notification::assertSentTo($claimer, \App\Notifications\ClaimAccepted::class, function ($notification) use ($listing) {
            return $notification->listing->id === $listing->id;
        });
    }

    public function test_decline_claim_sends_notification_to_claimer(): void
    {
        Notification::fake();

        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $poster->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'requested',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
            'scheduled_pickup_at' => now()->addDay(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.decline', $listing))
            ->assertSessionHas('status');

        Notification::assertSentTo($claimer, \App\Notifications\ClaimDeclined::class, function ($notification) use ($listing) {
            return $notification->listing->id === $listing->id;
        });
    }

    public function test_complete_sends_notification_to_claimer(): void
    {
        Notification::fake();

        $poster = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $poster->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
            'claimed_at' => now(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertSessionHas('status');

        Notification::assertSentTo($claimer, \App\Notifications\ListingCompleted::class, function ($notification) use ($listing) {
            return $notification->listing->id === $listing->id;
        });
    }
}