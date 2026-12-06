<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register', ['roles' => config('kalakalan.roles')]);
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'location' => $data['location'],
        ]);

        Auth::login($user);

        return redirect()->route('listings.index')->with('status', 'Welcome to Kalakalan, '.$user->name.'.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('listings.index'));
        }

        return back()
            ->withErrors(['email' => 'Those credentials don\'t match an account.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // Email verification methods
    public function showVerificationNotice(Request $request)
    {
        return ($request->user()->isAdmin() || $request->user()->hasVerifiedEmail())
            ? redirect()->route('listings.index')
            : view('auth.verify-email');
    }

    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = $request->user();

        // The signed URL already proves integrity; these two checks bind the
        // signature to the authenticated account so a link cannot verify another user.
        abort_unless((string) $user->getKey() === (string) $id, 403);
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), (string) $hash), 403);

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('listings.index')->with('status', 'Email already verified.');
        }

        $user->forceFill(['is_verified' => true]);
        $user->markEmailAsVerified();

        return redirect()->route('listings.index')->with('status', 'Email verified successfully.');
    }

    public function resendVerificationEmail(Request $request)
    {
        if ($request->user()->isAdmin() || $request->user()->hasVerifiedEmail()) {
            return redirect()->route('listings.index');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent!');
    }

    // Password reset methods
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );

        return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = \Illuminate\Support\Facades\Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => \Illuminate\Support\Facades\Hash::make($password),
                ])->setRememberToken(\Illuminate\Support\Str::random(60));
                $user->save();
            }
        );

        return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
