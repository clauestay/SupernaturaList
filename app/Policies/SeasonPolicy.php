<?php

namespace App\Policies;

use App\Models\Season;
use App\Models\User;

class SeasonPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Season $season): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Season $season): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Season $season): bool
    {
        return $user->isAdmin();
    }
}
