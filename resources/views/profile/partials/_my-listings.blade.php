@if ($listings->isEmpty())
    <div class="border-2 border-dashed border-line px-6 py-10 text-center card-interactive">
        <p class="font-display font-semibold text-lg">No listings yet.</p>
        <p class="mt-1 text-sm text-inksoft">When you post something, it'll show up here.</p>
        <a href="{{ route('listings.create') }}"
           class="btn-interactive btn-primary inline-block mt-4 px-4 py-2 text-sm font-semibold bg-leaf text-white">
            Post your first item
        </a>
    </div>
@else
    <h2 class="sr-only">My Listings</h2>
    <div class="grid gap-4 form-stagger" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
        @foreach ($listings as $listing)
            <x-listing-card :listing="$listing" />
        @endforeach
    </div>

    @if ($listings->hasPages())
        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    @endif
@endif