<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'available');
        $category = $request->get('category', 'all');
        $search = $request->get('q');

        $listings = Listing::with(['user', 'claimer'])
            ->category($category)
            ->status($status)
            ->search($search)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('listings.index', [
            'listings' => $listings,
            'categories' => config('kalakalan.categories'),
            'activeCategory' => $category,
            'activeStatus' => $status,
            'search' => $search,
            'counts' => [
                'total' => Listing::count(),
                'claimed' => Listing::where('status', 'claimed')->count(),
                'available' => Listing::where('status', 'available')->count(),
                'completed' => Listing::where('status', 'completed')->count(),
                'diverted_kg' => Listing::divertedKg()->sum('quantity_value'),
            ],
        ]);
    }

    public function create()
    {
        return view('listings.create', [
            'categories' => config('kalakalan.categories'),
            'conditions' => config('kalakalan.conditions'),
            'units' => config('kalakalan.units'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(config('kalakalan.categories')))],
            'quantity_value' => ['required', 'numeric', 'min:0.01'],
            'quantity_unit' => ['required', 'string', 'in:' . implode(',', array_keys(config('kalakalan.units')))],
            'condition' => ['required', 'string', 'in:' . implode(',', config('kalakalan.conditions'))],
            'description' => ['nullable', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:160'],
            'contact' => ['required', 'string', 'max:160'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('listings', 'public');
        }

        $request->user()->listings()->create($data);

        return redirect()->route('listings.index')
            ->with('status', 'Posted. Someone nearby just might need that.');
    }

    public function claim(Request $request, Listing $listing)
    {
        $data = $request->validate([
            'scheduled_pickup_at' => ['required', 'date', 'after:now'],
        ]);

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

        return back()->with('status', 'Request sent. The poster will confirm, and their contact details will stay hidden until they do.');
    }

    /** Poster accepts a pending request, locking in the pickup. */
    public function acceptClaim(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_unless($listing->status === 'requested', 409);

        $listing->update(['status' => 'claimed']);

        return back()->with('status', 'Request accepted. Your contact details are now visible to ' . ($listing->claimer->name ?? 'the requester') . '.');
    }

    /** Poster declines a pending request, returning the item to the board. */
    public function declineClaim(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_unless($listing->status === 'requested', 409);

        $listing->update([
            'status' => 'available',
            'claimed_by' => null,
            'claimed_at' => null,
            'scheduled_pickup_at' => null,
        ]);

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
        ]);

        return back()->with('status', 'Your request was withdrawn. The item is available again.');
    }

    /** Poster confirms the handover happened, logging it for waste-diversion reporting. */
    public function complete(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        abort_if($listing->status !== 'claimed', 409, 'This item isn\'t at the claimed stage yet.');

        $listing->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('status', 'Marked as picked up. Thanks for keeping it out of the landfill.');
    }
}
