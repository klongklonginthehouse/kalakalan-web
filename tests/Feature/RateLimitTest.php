<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rate_limited_after_5_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'test@test.com', 'password' => 'wrong'])
                ->assertStatus(302); // validation error, not 429
        }
        $this->post(route('login'), ['email' => 'test@test.com', 'password' => 'wrong'])
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    public function test_register_rate_limited_after_3_attempts(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('register'), [
                'name' => 'Test User',
                'email' => "test{$i}@test.com",
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'resident',
                'location' => 'Test Location',
            ])->assertStatus(302); // validation or success
        }
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test3@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    public function test_claim_rate_limited_after_5_attempts(): void
    {
        $user = \App\Models\User::factory()->create();
        $listing = $user->listings()->create([
            'title' => 'Test Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $claimer = \App\Models\User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            // Create a new listing each time since the first claim changes status
            $listing = $user->listings()->create([
                'title' => "Test Item {$i}",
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
                ->assertStatus(302);
        }

        // 6th attempt should be rate limited
        $listing = $user->listings()->create([
            'title' => 'Test Item 6',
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
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }
}
