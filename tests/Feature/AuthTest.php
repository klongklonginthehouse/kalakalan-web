<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // Registration tests
    public function test_registration_page_loads(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_user_can_register(): void
    {
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertRedirect(route('listings.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', ['email' => 'test@test.com']);
    }

    public function test_registration_requires_valid_email(): void
    {
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => 'password123',
            'password_confirmation' => 'different',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertSessionHasErrors('password');
    }

    public function test_registration_requires_min_8_char_password(): void
    {
        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@test.com',
            'password' => 'short',
            'password_confirmation' => 'short',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertSessionHasErrors('password');
    }

    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'taken@test.com']);

        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'taken@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'resident',
            'location' => 'Test Location',
        ])->assertSessionHasErrors('email');
    }

    // Login tests
    public function test_login_page_loads(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_login_page_offers_forgot_password_and_password_toggle(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee(route('password.request'), false);
        $response->assertSee('login-password-toggle', false);
        $response->assertSee('login-password-eye-hidden', false);
        $response->assertSee('login-password-eye-visible', false);
        $response->assertSee('wirePasswordToggle', false);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('listings.index'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_fails_for_nonexistent_user(): void
    {
        $this->post(route('login'), [
            'email' => 'nonexistent@test.com',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
    }

    public function test_remember_me_works(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => true,
        ])->assertRedirect(route('listings.index'));
    }

    // Logout tests
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    // Email verification tests
    public function test_unverified_user_redirected_to_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('listings.create'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_user_can_access_protected_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('listings.create'))
            ->assertOk();
    }

    public function test_demo_resident_can_access_protected_routes(): void
    {
        $this->seed();
        $nena = User::where('email', 'nena@example.com')->firstOrFail();

        $this->assertTrue($nena->hasVerifiedEmail());

        $this->actingAs($nena)
            ->get(route('listings.create'))
            ->assertOk();
    }

    public function test_verification_notice_page_loads(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify your email');
    }

    public function test_resend_verification_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');
    }

    // Password reset tests (covered in PasswordResetTest but adding here for completeness)
    public function test_forgot_password_page_loads(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    public function test_reset_link_sent_for_existing_user(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        $this->assertDatabaseCount('password_reset_tokens', 1);
    }
}
