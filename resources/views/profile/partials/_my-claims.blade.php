@if ($claims->isEmpty())
    <div class="border-2 border-dashed border-line px-6 py-10 text-center card-interactive">
        <p class="font-display font-semibold text-lg">No claims yet.</p>
        <p class="mt-1 text-sm text-inksoft">Items you've requested will appear here.</p>
        <a href="{{ route('listings.index') }}"
           class="btn-interactive btn-primary inline-block mt-4 px-4 py-2 text-sm font-semibold bg-leaf text-white">
            Browse materials
        </a>
    </div>
@else
    <h2 class="sr-only">My Claims</h2>
    <div class="space-y-4 form-stagger">
        @foreach ($claims as $claim)
            <article class="relative border-2 border-ink bg-card p-4 card-interactive">
                <div class="flex items-start gap-3">
                    <div class="flex-1">
                        <h3 class="font-display font-bold text-base">{{ $claim->title }}</h3>
                        <p class="text-sm text-inksoft mt-0.5">{{ $claim->quantityLabel() }} · {{ $claim->condition }}</p>
                        <p class="text-xs text-inksoft mt-1">Posted by {{ $claim->user->name }}</p>
                        @if ($claim->isForSale())
                            <p class="text-xs font-semibold text-rust mt-1">For sale &middot; {{ $claim->priceLabel() }}</p>
                        @endif
                    </div>
                    <span class="shrink-0 mt-0.5 border border-ink px-2 py-1 text-[10px] font-bold uppercase tracking-wider
                        @if ($claim->status === 'available') bg-leaf text-white
                        @elseif ($claim->status === 'requested') bg-marigold text-ink
                        @elseif ($claim->status === 'claimed') bg-ink text-white
                        @elseif ($claim->status === 'completed') bg-line text-ink
                        @else bg-line text-ink
                        @endif">
                        {{ $claim->status === 'completed' ? 'Picked up' : ucfirst($claim->status) }}
                    </span>
                </div>

                @if ($claim->status === 'requested')
                    <div class="mt-3 pt-3 border-t border-dashed border-line">
                        <p class="text-sm text-inksoft">Waiting for the poster to respond.</p>
                        <form method="POST" action="{{ route('listings.unclaim', $claim) }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn-interactive text-xs underline underline-offset-2 text-inksoft hover:text-rust">Withdraw request</button>
                        </form>
                    </div>
                @elseif ($claim->status === 'claimed')
                    <div class="mt-3 pt-3 border-t border-dashed border-line">
                        <p class="text-sm text-inksoft">Contact: {{ $claim->contact }}</p>
                        <form method="POST" action="{{ route('listings.unclaim', $claim) }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn-interactive text-xs underline underline-offset-2 text-inksoft hover:text-rust">Release this claim</button>
                        </form>
                    </div>
                @elseif ($claim->status === 'completed')
                    <div class="mt-3 pt-3 border-t border-dashed border-line">
                        <p class="text-sm text-inksoft">Picked up on {{ $claim->completed_at?->format('M j, Y') ?? 'unknown date' }}.</p>
                    </div>
                @endif
            </article>
        @endforeach
    </div>

    @if ($claims->hasPages())
        <div class="mt-8">
            {{ $claims->links() }}
        </div>
    @endif
@endif