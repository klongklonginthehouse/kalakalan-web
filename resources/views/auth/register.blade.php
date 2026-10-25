@extends('layouts.app')

@section('title', 'Create an account | Kalakalan')

@section('content')
<section class="page-enter px-5 py-12 max-w-sm mx-auto">
    <h1 class="font-display text-2xl font-bold mb-6">Create an account</h1>

    @if ($errors->any())
        <div class="mb-4 px-4 py-2.5 border-2 border-rust bg-white text-sm notification-enter" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="form-stagger space-y-4" id="register-form">
        @csrf
        <div>
            <label for="register-name" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Name</label>
            <input type="text" name="name" id="register-name" value="{{ old('name') }}" placeholder="e.g. Ate Nena, Purok 3"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required autofocus>
        </div>
        <div>
            <label for="register-email" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Email</label>
            <input type="email" name="email" id="register-email" value="{{ old('email') }}"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
        </div>
        <div>
            <label for="register-role" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">I'm signing up as</label>
            <select name="role" id="register-role" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
                @foreach ($roles as $key => $label)
                    <option value="{{ $key }}" {{ old('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="register-location" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Barangay / general location</label>
            <input type="text" name="location" id="register-location" value="{{ old('location') }}" placeholder="e.g. Barangay Poblacion" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
        </div>
        <div>
            <label for="register-password" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Password</label>
            <input type="password" name="password" id="register-password" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
        </div>
        <div>
            <label for="register-password-confirmation" class="text-xs font-semibold uppercase tracking-wide text-inksoft block mb-1.5">Confirm password</label>
            <input type="password" name="password_confirmation" id="register-password-confirmation" class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm" required>
        </div>
        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">Sign up</button>
    </form>

    <p class="text-sm text-inksoft mt-4">
        Already have an account? <a href="{{ route('login') }}" class="underline underline-offset-2 text-ink">Log in</a>
    </p>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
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
