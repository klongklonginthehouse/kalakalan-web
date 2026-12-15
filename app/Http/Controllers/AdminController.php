<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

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
        // Keep the admin flag and Laravel's email_verified_at in lockstep so the
        // `verified` middleware and the dashboard badge agree on one source of truth.
        $user->forceFill(['is_verified' => true]);
        $user->markEmailAsVerified();

        return back()->with('status', $user->name.' is now verified.');
    }

    public function unverifyUser(Request $request, User $user)
    {
        $user->forceFill([
            'is_verified' => false,
            'email_verified_at' => null,
        ])->save();

        return back()->with('status', $user->name.'\'s verification was removed.');
    }

    public function destroyListing(Request $request, Listing $listing)
    {
        if ($listing->photo_path) {
            Storage::disk('public')->delete($listing->photo_path);
        }

        $listing->delete();

        return back()->with('status', 'Listing removed.');
    }

    public function exportListings(Request $request)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="listings-'.now()->format('Y-m-d').'.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'ID',
                'Title',
                'Category',
                'Quantity',
                'Unit',
                'Type',
                'Price',
                'Condition',
                'Location',
                'Status',
                'Posted By',
                'Posted By Email',
                'Claimed By',
                'Claimed By Email',
                'Scheduled Pickup',
                'Completed At',
                'Created At',
            ]);

            foreach (Listing::with(['user', 'claimer'])->orderByDesc('created_at')->lazy() as $listing) {
                fputcsv($file, [
                    $listing->id,
                    $listing->title,
                    $listing->categoryLabel(),
                    $listing->quantity_value,
                    $listing->quantity_unit,
                    $listing->typeLabel(),
                    $listing->isForSale() ? $listing->price : '',
                    $listing->condition,
                    $listing->location,
                    $listing->status,
                    $listing->user->name,
                    $listing->user->email,
                    $listing->claimer?->name ?? '',
                    $listing->claimer?->email ?? '',
                    $listing->scheduled_pickup_at?->format('Y-m-d H:i') ?? '',
                    $listing->completed_at?->format('Y-m-d H:i') ?? '',
                    $listing->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function exportUsers(Request $request)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users-'.now()->format('Y-m-d').'.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Header row
            fputcsv($file, [
                'ID',
                'Name',
                'Email',
                'Role',
                'Location',
                'Verified',
                'Listings Count',
                'Claims Count',
                'Created At',
            ]);

            foreach (User::where('role', '!=', 'admin')->withCount(['listings', 'claims'])->orderByDesc('created_at')->lazy() as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->roleLabel(),
                    $user->location ?? '',
                    $user->is_verified ? 'Yes' : 'No',
                    $user->listings_count,
                    $user->claims_count,
                    $user->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
