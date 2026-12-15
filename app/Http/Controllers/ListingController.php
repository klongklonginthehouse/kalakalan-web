<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClaimListingRequest;
use App\Http\Requests\StoreListingRequest;
use App\Models\Listing;
use App\Notifications\ClaimAccepted;
use App\Notifications\ClaimDeclined;
use App\Notifications\ClaimRequested;
use App\Notifications\ListingCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'available');
        $category = $request->get('category', 'all');
        $type = $request->get('type', 'all');
        $search = $request->get('q');

        // Scout's search() is a static model entry point, not an Eloquent
        // builder scope. Constraints that must also apply to search results
        // go through query() on the Scout builder; only the plain listing
        // path chains them directly.
        $listings = $search
            ? Listing::search($search)
                ->query(fn ($q) => $q->with(['user', 'claimer'])
                    ->category($category)
                    ->type($type)
                    ->status($status)
                    ->latest())
                ->paginate(9)
            : Listing::query()
                ->with(['user', 'claimer'])
                ->category($category)
                ->type($type)
                ->status($status)
                ->latest()
                ->paginate(9);

        $listings->withQueryString();

        // Five aggregate queries per page view is a scaling tax. Cache
        // them briefly; a listing mutation clears the cache via a model
        // event so the numbers never go stale for more than a few seconds.
        $counts = Cache::remember('marketplace.counts', 60, function () {
            return [
                'total' => Listing::count(),
                'claimed' => Listing::where('status', 'claimed')->count(),
                'available' => Listing::where('status', 'available')->count(),
                'completed' => Listing::where('status', 'completed')->count(),
                'diverted_kg' => Listing::divertedKg()->sum('quantity_value'),
            ];
        });

        return view('listings.index', [
            'listings' => $listings,
            'categories' => config('kalakalan.categories'),
            'activeCategory' => $category,
            'activeStatus' => $status,
            'activeType' => $type,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    public function create()
    {
        return view('listings.create', [
            'categories' => config('kalakalan.categories'),
            'conditions' => config('kalakalan.conditions'),
            'units' => config('kalakalan.units'),
            'types' => config('kalakalan.listing_types'),
        ]);
    }

    public function store(StoreListingRequest $request)
    {
        $data = $request->validated();

        // Older clients and tests may omit listing_type. Treat that as a
        // donation, and never keep a price on something being given away.
        $data['listing_type'] ??= 'donation';

        if ($data['listing_type'] === 'donation') {
            $data['price'] = null;
        }

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('listings', 'public');
        }

        $request->user()->listings()->create($data);

        return redirect()->route('listings.index')
            ->with('status', 'Posted. Someone nearby just might need that.');
    }

    public function claim(ClaimListingRequest $request, Listing $listing)
    {
        // Owning your own listing is a hard no; a listing someone else already
        // requested is a soft no, handled below with a readable message.
        abort_if($listing->user_id === $request->user()->id, 403);

        $data = $request->validated();

        $requested = DB::transaction(function () use ($listing, $request, $data) {
            $fresh = Listing::whereKey($listing->id)->lockForUpdate()->firstOrFail();

            if ($fresh->status !== 'available') {
                return false;
            }

            $fresh->update([
                'status' => 'requested',
                'claimed_by' => $request->user()->id,
                'claimed_at' => now(),
                'scheduled_pickup_at' => $data['scheduled_pickup_at'],
            ]);

            return true;
        });

        if (! $requested) {
            return back()->with('error', 'Someone else just requested this one. Try another listing — there is usually more nearby.');
        }

        $listing->user->notify(new ClaimRequested($listing->fresh()));

        return back()->with('status', $listing->isForSale()
            ? 'Purchase request sent. The seller will confirm, then you can arrange cash payment and pickup.'
            : 'Request sent. The poster will confirm, and their contact details will stay hidden until they do.');
    }

    /** Poster accepts a pending request, locking in the pickup. */
    public function acceptClaim(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_unless($listing->status === 'requested', 409);

        $claimer = $listing->claimer;

        if (! $claimer) {
            $listing->update([
                'status' => 'available',
                'claimed_by' => null,
                'claimed_at' => null,
                'scheduled_pickup_at' => null,
            ]);

            return back()->with('error', 'That request belongs to an account that no longer exists. The item is available again.');
        }

        $listing->update(['status' => 'claimed']);

        $claimer->notify(new ClaimAccepted($listing));

        return back()->with('status', $listing->isForSale()
            ? 'Purchase accepted. Your contact details are now visible to '.$claimer->name.'. Agree on cash payment when you meet.'
            : 'Request accepted. Your contact details are now visible to '.$claimer->name.'.');
    }

    /** Poster declines a pending request, returning the item to the board. */
    public function declineClaim(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_unless($listing->status === 'requested', 409);

        $claimer = $listing->claimer;

        $listing->update([
            'status' => 'available',
            'claimed_by' => null,
            'claimed_at' => null,
            'scheduled_pickup_at' => null,
        ]);

        $claimer?->notify(new ClaimDeclined($listing));

        return back()->with('status', 'Request declined. The item is available again.');
    }

    public function unclaim(Request $request, Listing $listing)
    {
        abort_unless($listing->claimed_by === $request->user()->id, 403);
        abort_unless(in_array($listing->status, ['requested', 'claimed'], true), 409);

        $listing->update([
            'status' => 'available',
            'claimed_by' => null,
            'claimed_at' => null,
            'scheduled_pickup_at' => null,
            'claimer_confirmed_pickup_at' => null,
        ]);

        return back()->with('status', 'Your request was withdrawn. The item is available again.');
    }

    /** Poster confirms the handover happened, logging it for waste-diversion reporting. */
    public function complete(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_if($listing->status !== 'claimed', 409, 'This item isn\'t at the claimed stage yet.');

        $claimer = $listing->claimer;

        abort_unless($claimer, 409, 'That request belongs to an account that no longer exists.');
        abort_unless($listing->claimer_confirmed_pickup_at, 409,
            'The claimer has not confirmed pickup yet. Ask them to confirm first.');

        $listing->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $claimer->notify(new ListingCompleted($listing));

        return back()->with('status', $listing->isForSale()
            ? 'Sale completed. Thanks for keeping it out of the landfill.'
            : 'Marked as picked up. Thanks for keeping it out of the landfill.');
    }

    /** Claimer confirms the handover happened, so the poster can log it. */
    public function confirmPickup(Request $request, Listing $listing)
    {
        abort_unless($listing->claimed_by === $request->user()->id, 403);
        abort_unless($listing->status === 'claimed', 409, 'This item isn\'t at the claimed stage yet.');

        $listing->update(['claimer_confirmed_pickup_at' => now()]);

        $listing->user->notify(new \App\Notifications\PickupConfirmed($listing));

        return back()->with('status', 'Pickup confirmed. The poster can now log it.');
    }

    /** Poster releases a claimed item back to the board if the claimer never shows. */
    public function releaseClaim(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_unless($listing->status === 'claimed', 409, 'Only claimed items can be released.');

        $claimer = $listing->claimer;

        $listing->update([
            'status' => 'available',
            'claimed_by' => null,
            'claimed_at' => null,
            'scheduled_pickup_at' => null,
            'claimer_confirmed_pickup_at' => null,
        ]);

        $claimer?->notify(new \App\Notifications\ClaimDeclined($listing));

        return back()->with('status', 'The item is available again. Anyone can request it.');
    }
}
