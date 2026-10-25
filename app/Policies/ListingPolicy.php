<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    public function view(User $user, Listing $listing): bool
    {
        return true; // Public listings are viewable by anyone
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    public function claim(User $user, Listing $listing): bool
    {
        return $listing->status === 'available' && $user->id !== $listing->user_id;
    }

    public function accept(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id && $listing->status === 'requested';
    }

    public function decline(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id && $listing->status === 'requested';
    }

    public function complete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id && $listing->status === 'claimed';
    }
}