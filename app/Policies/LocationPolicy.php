<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Location;

class LocationPolicy
{
    /**
     * Determine if the given user can view the location.
     */
    public function view(User $user, Location $location): bool
    {
        // Only allow user to view locations belonging to their account
        return $location->accounts_id === $user->account_id;
    }

    /**
     * Determine if the user can create a location.
     */
    public function create(User $user): bool
    {
        // Allow all authenticated users to create
        return true;
    }

    /**
     * Determine if the user can update the location.
     */
    public function update(User $user, Location $location): bool
    {
        return $location->accounts_id === $user->account_id;
    }

    /**
     * Determine if the user can delete the location.
     */
    public function delete(User $user, Location $location): bool
    {
        return $location->accounts_id === $user->account_id;
    }
}
