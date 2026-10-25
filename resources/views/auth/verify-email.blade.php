@extends('layouts.app')

@section('title', 'Verify Email | Kalakalan')

@section('content')
<section class="page-enter px-5 py-12 max-w-sm mx-auto">
    <h1 class="font-display text-2xl font-bold mb-6">Verify your email</h1>

    <p class="text-sm text-inksoft mb-6">
        Thanks for signing up! We've sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
        Please check your inbox (and spam folder) and click the link to verify your email address.
    </p>

    <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
        @csrf
        <button type="submit" class="btn-interactive btn-primary w-full py-2.5 font-semibold text-sm bg-leaf text-white">
            Resend verification email
        </button>
    </form>

    <p class="text-sm text-inksoft mt-4">
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="btn-interactive text-sm font-medium text-ink hover:underline">Log out</button>
        </form>
    </p>
</section>
@endsection