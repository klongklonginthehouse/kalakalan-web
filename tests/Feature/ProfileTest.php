<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('My Profile');
    }

    public function test_profile_shows_my_listings_tab_by_default(): void
    {
        $user = User::factory()->create();
        $listing = $user->listings()->create([
            'title' => 'My Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'available',
        ]);

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('My Item');
    }

    public function test_profile_shows_my_claims_tab(): void
    {
        $owner = User::factory()->create();
        $claimer = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Claimed Item',
            'category' => 'paper',
            'quantity_value' => 1,
            'quantity_unit' => 'pcs',
            'condition' => 'Good',
            'location' => 'Test Location',
            'contact' => '0917-000-0001',
            'status' => 'claimed',
            'claimed_by' => $claimer->id,
        ]);

        $this->actingAs($claimer)
            ->get(route('profile', ['tab' => 'claims']))
            ->assertOk()
            ->assertSee('Claimed Item');
    }

    public function test_profile_shows_settings_tab(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('profile', ['tab' => 'settings']))
            ->assertOk()
            ->assertSee('Profile Information')
            ->assertSee('Change Password');
    }

    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create(['name' => 'Old Name', 'location' => 'Old Location']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'New Name',
                'location' => 'New Location',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertEquals('New Name', $user->fresh()->name);
        $this->assertEquals('New Location', $user->fresh()->location);
    }

    public function test_user_can_update_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('oldpassword')]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'oldpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_password_update_fails_with_wrong_current_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('oldpassword')]);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'wrongpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password');
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->get(route('profile'))
            ->assertRedirect(route('login'));
    }
}