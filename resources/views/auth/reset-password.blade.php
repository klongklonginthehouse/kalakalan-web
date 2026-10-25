@extends('layouts.app')

@section('title', 'Reset Password | Kalakalan')

@section('content')
<section class="page-enter px-5 py-12 max-w-sm mx-auto">
    <h1 class="font-display text-2xl font-bold mb-6">Reset password</h1>

    <p class="text-sm text-inksoft mb-6">
        Enter your new password below.
    </p>

    @if (session('status'))
        <div class="mb-4 px-4 py-2.5 border-2 border-leaf bg-white text-sm notification-enter" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4" id="reset-password-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div>
            <label for="email" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Email</label>
            <input type="email" name="email" id="email" value="{{ $email }}" readonly
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
        </div>

        <div>
            <label for="password" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">New Password</label>
            <input type="password" name="password" id="password"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autocomplete="new-password"
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p id="password-error" class="text-xs text-rust mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">
            Reset password
        </button>
    </form>

    <p class="text-sm text-inksoft mt-4">
        <a href="{{ route('login') }}" class="underline underline-offset-2 text-ink">Back to login</a>
    </p>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('reset-password-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.classList.contains('btn-loading')) {
                btn.classList.add('btn-loading');
                btn.disabled = true;
            }
        });
    }
});
</script>
@endsection