<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Team;
use App\Models\User;

trait ResolvesParticipantTeam
{
    protected function teamFor(User $user): ?Team
    {
        return Team::query()
            ->where('captain_id', $user->id)
            ->orWhereHas('members', fn ($query) => $query->where('user_id', $user->id))
            ->with([
                'members' => fn ($query) => $query->orderBy('name'),
                'registrations' => fn ($query) => $query->latest(),
                'registrations.tournament',
            ])
            ->first();
    }
}
