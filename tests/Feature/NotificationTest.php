<?php

namespace Tests\Feature;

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
            // The poster can only log a pickup the claimer has confirmed.
            'claimer_confirmed_pickup_at' => now(),
        ]);

        $this->actingAs($poster)
            ->post(route('listings.complete', $listing))
            ->assertSessionHas('status');

        Notification::assertSentTo($claimer, \App\Notifications\ListingCompleted::class, function ($notification) use ($listing) {
            return $notification->listing->id === $listing->id;
        });
    }

    public function test_accepted_notification_renders_accepted_copy_in_the_bell(): void
    {
        $user = User::factory()->create();

        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\ClaimAccepted::class,
            'data' => [
                'type' => 'claim_accepted',
                'listing_id' => 1,
                'listing_title' => 'Wooden dining table',
                'poster_contact' => '0917-000-0001',
            ],
            'read_at' => null,
        ]);

        $response = $this->actingAs($user)->get(route('listings.index'));

        $response->assertOk();
        $response->assertSee('Your request for');
        $response->assertSee('was accepted');
        $response->assertDontSee('Someone requested');
    }

    public function test_pickup_confirmed_notification_renders_friendly_copy(): void
    {
        $user = User::factory()->create();

        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => \App\Notifications\PickupConfirmed::class,
            'data' => [
                'type' => 'pickup_confirmed',
                'listing_id' => 1,
                'listing_title' => 'Wooden dining table',
            ],
            'read_at' => null,
        ]);

        $response = $this->actingAs($user)->get(route('listings.index'));

        $response->assertOk();
        $response->assertSee('Pickup confirmed for');
        $response->assertDontSee('App\\Notifications\\PickupConfirmed');
    }

    private function notificationFor(User $user): \Illuminate\Notifications\DatabaseNotification
    {
        return $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\ClaimRequested',
            'data' => ['type' => 'claim_requested', 'listing_title' => 'Test Item'],
            'read_at' => null,
        ]);
    }

    public function test_user_can_mark_all_their_own_notifications_read(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->notificationFor($user);
        $this->notificationFor($user);
        $otherNotification = $this->notificationFor($other);

        $this->actingAs($user)
            ->post(route('notifications.mark-all-read'))
            ->assertRedirect();

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
        $this->assertNull($otherNotification->fresh()->read_at);
    }

    public function test_user_cannot_mark_another_users_notification_read(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $notification = $this->notificationFor($owner);

        $this->actingAs($other)
            ->post(route('notifications.mark-read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_user_can_mark_their_own_notification_read(): void
    {
        $owner = User::factory()->create();
        $notification = $this->notificationFor($owner);

        $this->actingAs($owner)
            ->post(route('notifications.mark-read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
