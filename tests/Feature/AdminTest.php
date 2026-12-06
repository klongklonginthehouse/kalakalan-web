<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_loads(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin');
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'resident']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_verify_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['is_verified' => false, 'role' => 'resident']);

        $this->actingAs($admin)
            ->post(route('admin.users.verify', $user))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertTrue($user->fresh()->is_verified);
    }

    public function test_admin_can_unverify_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['is_verified' => true, 'role' => 'resident']);

        $this->actingAs($admin)
            ->post(route('admin.users.unverify', $user))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertFalse($user->fresh()->is_verified);
    }

    public function test_admin_can_delete_listing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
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

        $this->actingAs($admin)
            ->delete(route('admin.listings.destroy', $listing))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
    }

    public function test_admin_dashboard_shows_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(5)->create(['role' => 'resident']);
        User::factory()->count(2)->create(['role' => 'resident', 'is_verified' => false]);
        Listing::factory()->count(10)->create(['status' => 'available']);
        Listing::factory()->count(3)->create(['status' => 'claimed']);
        Listing::factory()->count(2)->create(['status' => 'completed', 'quantity_unit' => 'kg', 'quantity_value' => 5]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total users')
            ->assertSee('Pending verification')
            ->assertSee('Total listings');
    }

    public function test_admin_dashboard_shows_category_breakdown(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Listing::factory()->count(5)->create(['category' => 'paper', 'status' => 'available']);
        Listing::factory()->count(3)->create(['category' => 'plastic', 'status' => 'available']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Paper & Cardboard')
            ->assertSee('Plastic');
    }

    public function test_admin_dashboard_shows_users_with_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(15)->create(['role' => 'resident']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Go to page 2'); // Laravel pagination link text
    }

    public function test_admin_dashboard_shows_listings_with_pagination(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(5)->create()->each(function ($user) {
            Listing::factory()->count(3)->create(['user_id' => $user->id, 'status' => 'available']);
        });

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Go to page 2');
    }
}
