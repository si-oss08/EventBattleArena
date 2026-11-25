<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function view(User $user, Team $team): bool
    {
        return $team->isOwnedBy($user) || $team->members()->where('user_id', $user->id)->exists();
    }

    public function update(User $user, Team $team): bool
    {
        return $team->isOwnedBy($user);
    }

    public function delete(User $user, Team $team): bool
    {
        return $team->isOwnedBy($user) && ! $team->registrations()->where('status', 'approved')->exists();
    }

    public function manageMembers(User $user, Team $team): bool
    {
        return $team->isOwnedBy($user);
    }
}
