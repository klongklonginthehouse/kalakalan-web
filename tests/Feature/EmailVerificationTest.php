<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function signedUrlFor(User $user): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
        ]);
    }

    public function test_unverified_user_cannot_access_authenticated_routes(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user)->get(route('listings.create'))->assertRedirect(route('verification.notice'));
    }

    public function test_unverified_organization_account_is_also_blocked(): void
    {
        $user = User::factory()->unverified()->create(['role' => 'school_ngo']);
        $this->actingAs($user)->get(route('listings.create'))->assertRedirect(route('verification.notice'));
    }

    public function test_signed_verification_link_marks_the_email_verified(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get($this->signedUrlFor($user))
            ->assertRedirect(route('listings.index'));

        $fresh = $user->fresh();
        $this->assertTrue($fresh->hasVerifiedEmail());
        $this->assertTrue($fresh->is_verified);
    }

    public function test_unsigned_verification_url_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.verify', [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]))
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_url_for_another_account_is_rejected(): void
    {
        $victim = User::factory()->unverified()->create();
        $attacker = User::factory()->unverified()->create();

        $this->actingAs($attacker)
            ->get($this->signedUrlFor($victim))
            ->assertForbidden();

        $this->assertFalse($victim->fresh()->hasVerifiedEmail());
        $this->assertFalse($attacker->fresh()->hasVerifiedEmail());
    }

    public function test_wrong_hash_on_a_signed_url_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1('someone-else@example.com'),
        ]);

        $this->actingAs($user)->get($url)->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
