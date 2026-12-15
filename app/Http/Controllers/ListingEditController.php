<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateListingRequest;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingEditController extends Controller
{
    public function __invoke(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        abort_if($listing->status !== 'available', 409, 'Cannot edit listing that is not available.');

        return view('listings.edit', [
            'listing' => $listing,
            'categories' => config('kalakalan.categories'),
            'conditions' => config('kalakalan.conditions'),
            'units' => config('kalakalan.units'),
            'types' => config('kalakalan.listing_types'),
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        abort_if($listing->status !== 'available', 409, 'Cannot edit listing that is not available.');

        $data = $request->validated();

        // Keep the current type when a client omits it, and strip the price
        // when the owner switches the listing back to a donation.
        $data['listing_type'] ??= $listing->listing_type ?: 'donation';

        if ($data['listing_type'] === 'donation') {
            $data['price'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($listing->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('listings', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($listing->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->photo_path);
            }
            $data['photo_path'] = null;
        }

        $listing->update($data);

        return redirect()->route('listings.index')
            ->with('status', 'Listing updated.');
    }
}
