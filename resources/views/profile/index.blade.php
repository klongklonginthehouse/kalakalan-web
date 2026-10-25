@extends('layouts.app')

@section('title', 'My Profile | Kalakalan')

@section('content')
<section class="page-enter max-w-6xl mx-auto px-6 pt-10 pb-12">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display font-extrabold uppercase text-3xl sm:text-4xl leading-none">My Profile</h1>
            <p class="text-sm text-inksoft mt-2">Manage your listings, claims, and account settings.</p>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <nav class="mb-8 border-b-2 border-line" aria-label="Profile sections">
        <ul class="flex flex-wrap gap-1 -mb-px" role="tablist">
            <li role="presentation">
                <a href="{{ route('profile', ['tab' => 'listings']) }}"
                   class="btn-interactive px-4 py-2.5 text-sm font-medium border-2 border-ink rounded-t-none {{ $activeTab === 'listings' ? 'bg-ink text-kraft' : 'bg-white text-ink hover:bg-kraft' }}"
                   role="tab" aria-selected="{{ $activeTab === 'listings' }}">
                    My Listings ({{ $listings->total() }})
                </a>
            </li>
            <li role="presentation">
                <a href="{{ route('profile', ['tab' => 'claims']) }}"
                   class="btn-interactive px-4 py-2.5 text-sm font-medium border-2 border-ink rounded-t-none {{ $activeTab === 'claims' ? 'bg-ink text-kraft' : 'bg-white text-ink hover:bg-kraft' }}"
                   role="tab" aria-selected="{{ $activeTab === 'claims' }}">
                    My Claims ({{ $claims->total() }})
                </a>
            </li>
            <li role="presentation">
                <a href="{{ route('profile', ['tab' => 'settings']) }}"
                   class="btn-interactive px-4 py-2.5 text-sm font-medium border-2 border-ink rounded-t-none {{ $activeTab === 'settings' ? 'bg-ink text-kraft' : 'bg-white text-ink hover:bg-kraft' }}"
                   role="tab" aria-selected="{{ $activeTab === 'settings' }}">
                    Settings
                </a>
            </li>
        </ul>
    </nav>

    {{-- Tab Panels --}}
    <div role="tabpanel">
        @if ($activeTab === 'listings')
            @include('profile.partials._my-listings')
        @elseif ($activeTab === 'claims')
            @include('profile.partials._my-claims')
        @elseif ($activeTab === 'settings')
            @include('profile.partials._settings')
        @endif
    </div>
</section>
@endsection