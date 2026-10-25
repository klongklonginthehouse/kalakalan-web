<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __invoke(Request $request)
    {
        $tab = $request->query('tab', 'listings');

        $listings = $request->user()->listings()
            ->with(['claimer'])
            ->latest()
            ->paginate(10, ['*'], 'listings_page')
            ->withQueryString();

        $claims = $request->user()->claims()
            ->with(['user'])
            ->latest()
            ->paginate(10, ['*'], 'claims_page')
            ->withQueryString();

        return view('profile.index', [
            'activeTab' => $tab,
            'listings' => $listings,
            'claims' => $claims,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:160'],
        ]);

        $user->update($data);

        return back()->with('status', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'Password updated.');
    }
}