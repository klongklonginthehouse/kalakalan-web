<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $categoryCounts = Listing::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('admin.dashboard', [
            'stats' => [
                'total_listings' => Listing::count(),
                'available' => Listing::where('status', 'available')->count(),
                'requested' => Listing::where('status', 'requested')->count(),
                'claimed' => Listing::where('status', 'claimed')->count(),
                'completed' => Listing::where('status', 'completed')->count(),
                'diverted_kg' => Listing::divertedKg()->sum('quantity_value'),
                'total_users' => User::where('role', '!=', 'admin')->count(),
                'pending_verification' => User::where('is_verified', false)->where('role', '!=', 'admin')->count(),
            ],
            'categories' => config('kalakalan.categories'),
            'categoryCounts' => $categoryCounts,
            'users' => User::where('role', '!=', 'admin')->withCount(['listings', 'claims'])->orderByDesc('created_at')->paginate(10, ['*'], 'users_page'),
            'listings' => Listing::with('user')->orderByDesc('created_at')->paginate(10, ['*'], 'listings_page'),
        ]);
    }

    public function verifyUser(Request $request, User $user)
    {
        $user->update(['is_verified' => true]);
        return back()->with('status', $user->name . ' is now verified.');
    }

    public function unverifyUser(Request $request, User $user)
    {
        $user->update(['is_verified' => false]);
        return back()->with('status', $user->name . '\'s verification was removed.');
    }

    public function destroyListing(Request $request, Listing $listing)
    {
        $listing->delete();
        return back()->with('status', 'Listing removed.');
    }
}
