@props(['listing'])

<article class="relative border-2 border-ink bg-card flex flex-col card-interactive">
    @if ($listing->status === 'requested')
        <div class="absolute top-3 -right-2 border-2 border-ink text-ink bg-marigold px-2 py-0.5 text-xs font-bold -rotate-12 font-display">
            REQUESTED
        </div>
    @elseif ($listing->status === 'claimed')
        <div class="absolute top-3 -right-2 border-2 border-rust text-rust bg-white/90 px-2 py-0.5 text-xs font-bold -rotate-12 font-display">
            CLAIMED
        </div>
    @elseif ($listing->status === 'completed')
        <div class="absolute top-3 -right-2 border-2 border-leaf text-leaf bg-white/90 px-2 py-0.5 text-xs font-bold -rotate-12 font-display">
            PICKED UP
        </div>
    @endif

    @if ($listing->photoUrl())
        <img src="{{ $listing->photoUrl() }}" alt="{{ $listing->title }}" class="w-full h-40 object-cover border-b-2 border-ink">
    @endif

    <div class="flex items-center gap-2 px-4 pt-4">
        <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $listing->categoryAccent() }}"></span>
        <span class="text-xs font-semibold uppercase tracking-wide text-inksoft">{{ $listing->categoryLabel() }}</span>
    </div>

    <div class="px-4 pt-2 flex items-center gap-2">
        @if ($listing->isForSale())
            <span class="border-2 border-rust bg-rust px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white font-display">For sale</span>
            <span class="font-display font-bold text-lg">{{ $listing->priceLabel() }}</span>
        @else
            <span class="border-2 border-leaf px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-leaf font-display">Donation</span>
        @endif
    </div>

    <div class="px-4 pt-2">
        <h3 class="font-display font-bold text-base leading-snug">{{ $listing->title }}</h3>
        <p class="text-sm mt-0.5 text-inksoft">{{ $listing->quantityLabel() }} · {{ $listing->condition }}</p>
    </div>

    @if ($listing->description)
        <p class="px-4 pt-2 text-sm leading-relaxed text-inksoft">{{ $listing->description }}</p>
    @endif

    <div class="mt-3 mx-4 pt-3 border-t border-dashed border-line">
        <p class="text-sm">{{ $listing->location }}</p>
        <p class="text-xs mt-1 text-inksoft">
            Posted by {{ $listing->user->name }}{{ $listing->user->is_verified ? ' (verified)' : '' }}
        </p>
        @if ($listing->scheduled_pickup_at && $listing->status !== 'available')
            <p class="text-xs mt-1 text-inksoft">Proposed pickup: {{ $listing->scheduled_pickup_at->format('M j, g:ia') }}</p>
        @endif
    </div>

    <div class="mt-auto px-4 py-3">
        @auth
            @if ($listing->status === 'available' && $listing->user_id !== auth()->id())
                <form method="POST" action="{{ route('listings.claim', $listing) }}" class="space-y-2">
                    @csrf
                    <label for="pickup-{{ $listing->id }}" class="text-xs font-semibold uppercase tracking-wide text-inksoft block">Propose a pickup time</label>
                    <input type="datetime-local" name="scheduled_pickup_at" id="pickup-{{ $listing->id }}"
                           min="{{ now()->format('Y-m-d\TH:i') }}" required
                           aria-describedby="pickup-hint-{{ $listing->id }}"
                           class="w-full border-2 border-ink bg-white px-2 py-1.5 text-base sm:text-sm">
                    <p id="pickup-hint-{{ $listing->id }}" class="text-xs text-inksoft">{{ $listing->isForSale() ? 'The seller confirms, then you pay cash when you meet.' : 'The poster confirms before your details are shared.' }}</p>
                    <button class="w-full py-2 text-sm font-semibold bg-ink text-kraft hover:bg-leaf transition-colors">{{ $listing->isForSale() ? 'Buy for '.$listing->priceLabel() : 'Request this' }} →</button>
                </form>
            @elseif ($listing->status === 'available' && $listing->user_id === auth()->id())
                <p class="text-sm text-inksoft">This is your listing.</p>
            @elseif ($listing->status === 'requested' && $listing->claimed_by === auth()->id())
                <div class="text-sm">
                    <p class="font-semibold">{{ $listing->isForSale() ? 'Purchase request sent, waiting for the seller.' : 'Request sent, waiting for the poster.' }}</p>
                    <p class="text-inksoft mt-0.5">Their contact stays hidden until they accept.</p>
                    <form method="POST" action="{{ route('listings.unclaim', $listing) }}" class="mt-1">
                        @csrf
                        <button class="text-xs underline underline-offset-2 text-inksoft hover:text-ink">Withdraw request</button>
                    </form>
                </div>
            @elseif ($listing->status === 'requested' && $listing->user_id === auth()->id())
                <div class="text-sm">
                    <p class="font-semibold">{{ $listing->claimer->name ?? 'Someone' }} {{ $listing->isForSale() ? 'wants to buy this for '.$listing->priceLabel() : 'wants this' }}.</p>
                    <p class="text-inksoft mt-0.5">Reply: {{ $listing->claimer->email ?? 'N/A' }}</p>
                    <div class="flex gap-2 mt-2">
                        <form method="POST" action="{{ route('listings.accept', $listing) }}" class="flex-1">
                            @csrf
                            <button class="w-full py-2 text-sm font-semibold bg-leaf text-white hover:opacity-95 transition-opacity">Accept</button>
                        </form>
                        <form method="POST" action="{{ route('listings.decline', $listing) }}" class="flex-1">
                            @csrf
                            <button class="w-full py-2 text-sm font-semibold border-2 border-ink hover:bg-white transition-colors">Decline</button>
                        </form>
                    </div>
                </div>
            @elseif ($listing->status === 'requested')
                <p class="text-sm text-inksoft">{{ $listing->isForSale() ? 'Buyer request from '.($listing->claimer->name ?? 'someone').', waiting for the seller to confirm.' : 'Requested by '.($listing->claimer->name ?? 'someone').', waiting for the poster to confirm.' }}</p>
            @elseif ($listing->status === 'claimed' && $listing->claimed_by === auth()->id())
                <div class="text-sm">
                    <p class="font-semibold">{{ $listing->isForSale() ? 'You are buying this.' : 'You claimed this.' }}</p>
                    <p class="text-inksoft">Contact: {{ $listing->contact }}</p>
                    @if ($listing->isForSale())
                        <p class="text-inksoft mt-0.5">Agreed price: <span class="font-semibold">{{ $listing->priceLabel() }}</span>. Pay in cash on pickup.</p>
                    @endif
                    <div class="mt-2">
                        @if ($listing->claimer_confirmed_pickup_at)
                            <p class="text-xs text-leaf font-semibold mb-1">✓ Pickup confirmed — tell the poster to log it.</p>
                        @else
                            <form method="POST" action="{{ route('listings.confirm-pickup', $listing) }}" class="mb-2">
                                @csrf
                                <button class="w-full py-2 text-sm font-semibold bg-leaf text-white">I picked this up</button>
                            </form>
                            <p class="text-xs text-inksoft mb-1">Pick it up, then confirm here so the poster can log the diversion.</p>
                        @endif
                        <form method="POST" action="{{ route('listings.unclaim', $listing) }}">
                            @csrf
                            <button class="text-xs underline underline-offset-2 text-inksoft hover:text-ink">{{ $listing->isForSale() ? 'Cancel this purchase' : 'Release this claim' }}</button>
                        </form>
                    </div>
                </div>
            @elseif ($listing->status === 'claimed' && $listing->user_id === auth()->id())
                <div class="text-sm">
                    <p class="text-inksoft mb-2">{{ $listing->isForSale() ? 'Buyer: ' : 'Claimed by ' }}{{ $listing->claimer->name ?? 'someone' }}.</p>
                    @if ($listing->claimer_confirmed_pickup_at)
                        <form method="POST" action="{{ route('listings.complete', $listing) }}" class="mb-2">
                            @csrf
                            <button class="w-full py-2 text-sm font-semibold bg-leaf text-white">Mark as picked up</button>
                        </form>
                        <p class="text-xs text-inksoft mb-1">The {{ $listing->isForSale() ? 'buyer has' : 'claimer has' }} confirmed. Log the handover to count the diversion.</p>
                    @else
                        <p class="text-xs text-inksoft mb-2">Waiting on the {{ $listing->isForSale() ? 'buyer' : 'claimer' }} to confirm pickup.</p>
                    @endif
                    <form method="POST" action="{{ route('listings.release', $listing) }}">
                        @csrf
                        <button class="text-xs underline underline-offset-2 text-inksoft hover:text-rust">Release back to the board</button>
                    </form>
                </div>
            @elseif ($listing->status === 'completed')
                <p class="text-sm text-inksoft">{{ $listing->isForSale() ? 'Bought by ' : 'Picked up by ' }}{{ $listing->claimer->name ?? 'someone' }}.</p>
            @else
                <p class="text-sm text-inksoft">Claimed by {{ $listing->claimer->name ?? 'someone' }}</p>
            @endif
        @else
            @if ($listing->status === 'available')
                <a href="{{ route('login') }}" class="block text-center w-full py-2 text-sm font-semibold bg-ink text-kraft">Log in to {{ $listing->isForSale() ? 'buy' : 'request' }}</a>
            @else
                <p class="text-sm text-inksoft">{{ $listing->status === 'completed' ? 'Picked up' : ($listing->status === 'requested' ? 'Requested' : 'Claimed') }} by {{ $listing->claimer->name ?? 'someone' }}</p>
            @endif
        @endauth
    </div>
</article>
