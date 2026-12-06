<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingDeleteController extends Controller
{
    public function __invoke(Request $request, Listing $listing)
    {
        $this->authorize('delete', $listing);

        abort_if($listing->status !== 'available', 409, 'Cannot delete listing that is not available.');

        if ($listing->photo_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->photo_path);
        }

        $listing->delete();

        return redirect()->route('listings.index')
            ->with('status', 'Listing deleted.');
    }
}
