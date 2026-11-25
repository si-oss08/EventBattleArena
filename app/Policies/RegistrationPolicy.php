<?php

namespace App\Policies;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function create(User $user, int $teamId): bool
    {
        return $user->team()->whereKey($teamId)->exists();
    }

    public function view(User $user, Registration $registration): bool
    {
        return $registration->team->isOwnedBy($user)
            || $registration->team->members()->where('user_id', $user->id)->exists();
    }

    public function delete(User $user, Registration $registration): bool
    {
        return $registration->team->isOwnedBy($user)
            && $registration->status === RegistrationStatus::Pending;
    }

    public function verify(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }
}
