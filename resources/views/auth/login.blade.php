@extends('layouts.app')

@section('title', 'Log in | Kalakalan')

@section('content')
<section class="page-enter px-5 py-12 max-w-sm mx-auto">
    <h1 class="font-display text-2xl font-bold mb-6">Log in</h1>

    @if ($errors->any())
        <div class="mb-4 px-4 py-2.5 border-2 border-rust bg-white text-sm notification-enter" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="form-stagger space-y-4" id="login-form">
        @csrf
        <div>
            <label for="login-email" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Email</label>
            <input type="email" name="email" id="login-email" value="{{ old('email') }}"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autofocus
                   @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror>
            @error('email')
                <p id="login-email-error" class="text-xs text-rust mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="login-password" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Password</label>
            <input type="password" name="password" id="login-password"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required
                   @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror>
            @error('password')
                <p id="login-password-error" class="text-xs text-rust mt-1">{{ $message }}</p>
            @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-inksoft">
            <input type="checkbox" name="remember"> Remember me
        </label>
        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">Log in</button>
    </form>

    <p class="text-sm text-inksoft mt-4">
        New here? <a href="{{ route('register') }}" class="underline underline-offset-2 text-ink">Create an account</a>
    </p>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('login-form');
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
