@extends('layouts.app')

@section('content')

<section class="page-enter px-5 pt-10 pb-8 max-w-3xl">
    <h1 class="font-display text-3xl sm:text-4xl font-bold leading-tight max-w-[20ch]">
        Someone's leftover cardboard is someone else's raw material.
    </h1>
    <p class="mt-3 text-base leading-relaxed text-inksoft max-w-[56ch]">
        List the cardboard, bottles, old chair, or textbooks you'd otherwise throw out, then let
        neighbors, junk shops, schools, or community groups claim them, or buy them, before they hit the bin.
    </p>
    <div class="mt-6 flex flex-wrap gap-6 items-center">
        <a href="{{ auth()->check() ? route('listings.create') : route('login') }}"
           class="btn-interactive btn-primary px-5 py-2.5 font-semibold text-sm bg-leaf text-white inline-block">
            Post something
        </a>
        <div class="flex gap-5 text-sm flex-wrap">
            <div><span class="font-display font-bold text-lg">{{ $counts['total'] }}</span> <span class="text-inksoft">listed</span></div>
            <div><span class="font-display font-bold text-lg">{{ $counts['available'] }}</span> <span class="text-inksoft">up for grabs</span></div>
            <div><span class="font-display font-bold text-lg">{{ $counts['completed'] }}</span> <span class="text-inksoft">picked up</span></div>
            <div><span class="font-display font-bold text-lg">{{ number_format($counts['diverted_kg'], 1) }} kg</span> <span class="text-inksoft">diverted from landfill</span></div>
        </div>
    </div>
</section>

<section class="px-5 pb-4">
    <form method="GET" action="{{ route('listings.index') }}" class="max-w-md form-stagger" role="search">
        <input type="hidden" name="category" value="{{ $activeCategory }}">
        <input type="hidden" name="status" value="{{ $activeStatus }}">
        <input type="hidden" name="type" value="{{ $activeType }}">
        <label for="listing-search" class="sr-only">Search listings</label>
        <div class="flex">
            <input type="search" name="q" id="listing-search" value="{{ $search }}" placeholder="Search listings…"
                   class="input-animated w-full border-2 border-ink bg-white px-3 py-2 text-base sm:text-sm">
            <button type="submit" class="btn-interactive px-4 border-2 border-l-0 border-ink bg-card text-sm font-semibold hover:bg-white transition-colors">Search</button>
        </div>
    </form>
</section>

<section class="px-5 py-3 border-y-2 border-line bg-kraft">
    <div class="flex flex-wrap gap-2 pb-1">
        <a href="{{ route('listings.index', array_filter(['status' => $activeStatus, 'category' => 'all', 'type' => $activeType, 'q' => $search])) }}"
           @if ($activeCategory === 'all') aria-current="true" @endif
           class="btn-interactive whitespace-nowrap px-3 py-2 text-sm border-2 border-ink shrink-0 {{ $activeCategory === 'all' ? 'bg-ink text-kraft' : '' }}">
            All materials
        </a>
        @foreach ($categories as $key => $cat)
            <a href="{{ route('listings.index', array_filter(['status' => $activeStatus, 'category' => $key, 'type' => $activeType, 'q' => $search])) }}"
               @if ($activeCategory === $key) aria-current="true" @endif
               class="btn-interactive whitespace-nowrap px-3 py-2 text-sm border-2 border-ink shrink-0 flex items-center gap-1.5 {{ $activeCategory === $key ? 'bg-ink text-kraft' : '' }}">
                <span class="w-2 h-2 rounded-full" style="background: {{ $cat['accent'] }}"></span>
                {{ $cat['label'] }}
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-1 text-sm mt-2">
        <span class="self-center pr-1 text-xs font-semibold uppercase tracking-wide text-inksoft">Offer</span>
        @foreach (['all' => 'Everything', 'donation' => 'Donations', 'sale' => 'For sale'] as $key => $label)
            <a href="{{ route('listings.index', array_filter(['type' => $key, 'status' => $activeStatus, 'category' => $activeCategory, 'q' => $search])) }}"
               @if ($activeType === $key) aria-current="true" @endif
               class="btn-interactive px-3 py-1.5 border-2 border-ink {{ $activeType === $key ? 'bg-leaf text-white' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="flex items-center justify-between mt-2">
        <div class="flex flex-wrap gap-1 text-sm">
            @foreach (['available' => 'Available', 'requested' => 'Requests', 'claimed' => 'Claimed', 'completed' => 'Picked up', 'all' => 'All'] as $key => $label)
                <a href="{{ route('listings.index', array_filter(['status' => $key, 'category' => $activeCategory, 'type' => $activeType, 'q' => $search])) }}"
                   @if ($activeStatus === $key) aria-current="true" @endif
                   class="btn-interactive px-3 py-1.5 border-2 border-ink {{ $activeStatus === $key ? 'bg-ink text-kraft' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="px-5 py-8">
    @if ($errors->any())
        <div class="mb-5 border-2 border-rust bg-card px-4 py-3 text-sm notification-enter" role="alert">
            <p class="font-semibold text-rust">That request could not be sent.</p>
            <ul class="list-disc pl-5 mt-1 text-ink">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($listings->isEmpty())
        <div class="border-2 border-dashed border-line px-6 py-10 text-center max-w-md mx-auto page-enter">
            <p class="font-display font-semibold text-lg">Nothing here yet.</p>
            <p class="mt-1 text-sm text-inksoft">Be the first to list something for this filter, someone's probably looking for it.</p>
            <a href="{{ auth()->check() ? route('listings.create') : route('login') }}"
               class="btn-interactive btn-primary inline-block mt-4 px-4 py-2 text-sm font-semibold bg-leaf text-white">
                Post something
            </a>
        </div>
    @else
        <h2 class="sr-only">Listings</h2>
        <div class="grid gap-4 form-stagger" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
            @foreach ($listings as $listing)
                <x-listing-card :listing="$listing" />
            @endforeach
        </div>
        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    @endif
</section>

@endsection
