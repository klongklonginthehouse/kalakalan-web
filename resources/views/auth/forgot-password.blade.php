@extends('layouts.app')

@section('title', 'Forgot Password | Kalakalan')

@section('content')
<section class="page-enter px-5 py-12 max-w-sm mx-auto">
    <h1 class="font-display text-2xl font-bold mb-6">Forgot password</h1>

    <p class="text-sm text-inksoft mb-6">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    @if (session('status'))
        <div class="mb-4 px-4 py-2.5 border-2 border-leaf bg-white text-sm notification-enter" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4" id="forgot-password-form">
        @csrf
        <div>
            <label for="email" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autofocus
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="text-xs text-rust mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">
            Send reset link
        </button>
    </form>

    <p class="text-sm text-inksoft mt-4">
        <a href="{{ route('login') }}" class="underline underline-offset-2 text-ink">Back to login</a>
    </p>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('forgot-password-form');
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