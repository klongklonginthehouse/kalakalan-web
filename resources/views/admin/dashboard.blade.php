@extends('layouts.app')

@section('title', 'Admin & Analytics | Kalakalan')

@section('content')
<section class="max-w-6xl mx-auto px-6 pt-12 pb-10">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display font-extrabold uppercase text-3xl sm:text-4xl leading-none">Admin & Analytics</h1>
            <p class="text-sm text-inksoft mt-2">Waste diversion reporting, user verification, and listing moderation.</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-inksoft">
            <span class="bg-marigold border border-ink text-ink font-bold uppercase tracking-wider px-2.5 py-1">Admin view</span>
            <span>Signed in as {{ auth()->user()->roleLabel() }}</span>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.export.listings') }}" class="btn-interactive btn-primary px-4 py-2 text-sm font-semibold text-xs uppercase tracking-wider border border-ink">Export Listings (CSV)</a>
            <a href="{{ route('admin.export.users') }}" class="btn-interactive px-4 py-2 text-sm font-semibold text-xs uppercase tracking-wider border border-ink bg-card text-ink hover:bg-white transition-colors">Export Users (CSV)</a>
        </div>
    </div>

    @php
        $roleChip = [
            'resident' => 'bg-[#E4DCC8] text-ink',
            'junk_shop' => 'bg-[#D8E2D6] text-leaf',
            'school_ngo' => 'bg-[#E8D3C3] text-[#7A3418]',
            'admin' => 'bg-ink text-white',
        ];
        $statusPill = [
            'available' => 'bg-leaf text-white',
            'requested' => 'bg-marigold text-ink',
            'claimed' => 'bg-ink text-white',
            'completed' => 'bg-line text-ink',
        ];
    @endphp

    {{-- Stats --}}
    <div class="grid gap-3 mb-10" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));">
        @foreach ([
            'Total listings' => $stats['total_listings'],
            'Available' => $stats['available'],
            'Claim requests' => $stats['requested'],
            'Claimed' => $stats['claimed'],
            'Picked up' => $stats['completed'],
            'kg diverted' => number_format($stats['diverted_kg'], 1),
            'Total users' => $stats['total_users'],
            'Pending verification' => $stats['pending_verification'],
        ] as $label => $value)
            <div class="border border-ink px-4 py-4 {{ $label === 'Pending verification' && $value > 0 ? 'bg-[#F3E3BE]' : 'bg-card' }}">
                <div class="font-display font-extrabold text-3xl leading-none tabular-nums">{{ $value }}</div>
                <div class="text-[11px] uppercase tracking-wider font-semibold text-inksoft mt-2">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    {{-- Category breakdown --}}
    <h2 class="font-display font-bold text-xl mb-3">Listings by category</h2>
    <div class="mb-10 border border-ink bg-card divide-y divide-line">
        @foreach ($categories as $key => $cat)
            @php $count = $categoryCounts[$key] ?? 0; $max = max(1, $categoryCounts->max()); @endphp
            <div class="flex items-center gap-3 px-4 py-2.5 text-sm">
                <span class="w-2.5 h-2.5 shrink-0 border border-ink/30" style="background: {{ $cat['accent'] }}"></span>
                <span class="flex-1">{{ $cat['label'] }}</span>
                <div class="hidden sm:block h-1.5 w-32 bg-line/60">
                    <div class="h-full" style="width: {{ $max > 0 ? round($count / $max * 100) : 0 }}%; background: {{ $cat['accent'] }}"></div>
                </div>
                <span class="font-semibold tabular-nums w-8 text-right">{{ $count }}</span>
            </div>
        @endforeach
    </div>

    {{-- Users --}}
    <div class="flex items-baseline justify-between mb-3">
        <h2 class="font-display font-bold text-xl">Users</h2>
        <span class="text-xs text-inksoft">{{ $users->total() }} total</span>
    </div>
    <div class="mb-2 border border-ink bg-card overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-ink text-white text-left text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-2.5 font-semibold">Name</th>
                    <th class="px-4 py-2.5 font-semibold">Role</th>
                    <th class="px-4 py-2.5 font-semibold">Location</th>
                    <th class="px-4 py-2.5 font-semibold">Posted / Claimed</th>
                    <th class="px-4 py-2.5 font-semibold">Verified</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($users as $user)
                    <tr class="hover:bg-kraft/60">
                        <td class="px-4 py-2.5 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-2.5">
                            <span class="inline-block border border-ink/20 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $roleChip[$user->role] ?? 'bg-[#E4DCC8] text-ink' }}">
                                {{ $user->roleLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-inksoft">{{ $user->location ?? 'N/A' }}</td>
                        <td class="px-4 py-2.5 text-inksoft tabular-nums">{{ $user->listings_count }} / {{ $user->claims_count }}</td>
                        <td class="px-4 py-2.5">
                            @if ($user->is_verified)
                                <span class="text-leaf font-semibold text-xs">✓ Verified</span>
                            @else
                                <span class="text-inksoft">Unverified</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <form method="POST" action="{{ route($user->is_verified ? 'admin.users.unverify' : 'admin.users.verify', $user) }}">
                                @csrf
                                <button class="text-xs font-semibold underline underline-offset-2 {{ $user->is_verified ? 'text-inksoft hover:text-rust' : 'text-leaf hover:text-ink' }}">
                                    {{ $user->is_verified ? 'Remove verification' : 'Verify' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mb-10">{{ $users->links() }}</div>

    {{-- Listings --}}
    <div class="flex items-baseline justify-between mb-3">
        <h2 class="font-display font-bold text-xl">Listings</h2>
        <span class="text-xs text-inksoft">{{ $listings->total() }} total</span>
    </div>
    <div class="border border-ink bg-card overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-ink text-white text-left text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-2.5 font-semibold">Title</th>
                    <th class="px-4 py-2.5 font-semibold">Posted by</th>
                    <th class="px-4 py-2.5 font-semibold">Type</th>
                    <th class="px-4 py-2.5 font-semibold">Status</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach ($listings as $listing)
                    <tr class="hover:bg-kraft/60">
                        <td class="px-4 py-2.5 font-medium">{{ $listing->title }}</td>
                        <td class="px-4 py-2.5 text-inksoft">{{ $listing->user->name }}</td>
                        <td class="px-4 py-2.5">
                            @if ($listing->isForSale())
                                <span class="font-semibold">{{ $listing->priceLabel() }}</span>
                            @else
                                <span class="text-inksoft">Donation</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5">
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border border-ink/20 {{ $statusPill[$listing->status] ?? 'bg-line text-ink' }}">
                                {{ $listing->status === 'completed' ? 'Picked up' : ucfirst($listing->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                                  onsubmit="return confirm('Remove this listing?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs font-semibold underline underline-offset-2 text-rust hover:text-ink">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-2">{{ $listings->links() }}</div>
</section>
@endsection
