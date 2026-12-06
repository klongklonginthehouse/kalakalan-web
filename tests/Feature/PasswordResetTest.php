<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_reset_link_not_sent_for_nonexistent_user(): void
    {
        $this->post(route('password.email'), ['email' => 'nonexistent@test.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_reset_password_page_loads_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::getRepository()->create($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk();
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::getRepository()->create($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_reset_fails_with_mismatched_confirmation(): void
    {
        $user = User::factory()->create();
        $token = Password::getRepository()->create($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword',
        ])->assertSessionHasErrors('password');
    }

    public function test_expired_token_shows_friendly_error(): void
    {
        $user = User::factory()->create();
        // Create a token manually with old timestamp
        $token = \Illuminate\Support\Facades\DB::table('password_reset_tokens')->insertGetId([
            'email' => $user->email,
            'token' => \Illuminate\Support\Facades\Hash::make('expired-token'),
            'created_at' => now()->subHours(2),
        ]);
        $expiredToken = 'expired-token';

        $this->post(route('password.update'), [
            'token' => $expiredToken,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('email');
    }
}
