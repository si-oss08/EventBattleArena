<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function register(Team $team, Tournament $tournament): Registration
    {
        if (! $tournament->isRegistrationOpen()) {
            throw ValidationException::withMessages([
                'tournament_id' => 'Pendaftaran turnamen belum dibuka atau sudah ditutup.',
            ]);
        }

        if ($tournament->approvedTeamCount() >= $tournament->max_teams) {
            throw ValidationException::withMessages([
                'tournament_id' => 'Kuota turnamen sudah penuh.',
            ]);
        }

        if ($team->members()->count() < 5) {
            throw ValidationException::withMessages([
                'tournament_id' => 'Tim harus memiliki minimal 5 anggota sebelum mendaftar.',
            ]);
        }

        if ($team->registrations()->where('tournament_id', $tournament->id)->exists()) {
            throw ValidationException::withMessages([
                'tournament_id' => 'Tim ini sudah terdaftar pada turnamen tersebut.',
            ]);
        }

        return DB::transaction(function () use ($team, $tournament): Registration {
            return Registration::create([
                'tournament_id' => $tournament->id,
                'team_id' => $team->id,
                'status' => RegistrationStatus::Pending->value,
            ]);
        });
    }

    public function approve(Registration $registration, User $admin): void
    {
        if ($registration->status !== RegistrationStatus::Pending) {
            throw ValidationException::withMessages([
                'registration' => 'Pendaftaran ini sudah diproses.',
            ]);
        }

        DB::transaction(function () use ($registration, $admin): void {
            $tournament = Tournament::query()->lockForUpdate()->findOrFail($registration->tournament_id);
            $approved = $tournament->approvedRegistrations()->count();

            if ($approved >= $tournament->max_teams) {
                throw ValidationException::withMessages([
                    'registration' => 'Kuota turnamen sudah penuh, pendaftaran tidak dapat disetujui.',
                ]);
            }

            $registration->update([
                'status' => RegistrationStatus::Approved->value,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);
        });
    }

    public function reject(Registration $registration, User $admin, ?string $note = null): void
    {
        if ($registration->status !== RegistrationStatus::Pending) {
            throw ValidationException::withMessages([
                'registration' => 'Pendaftaran ini sudah diproses.',
            ]);
        }

        $registration->update([
            'status' => RegistrationStatus::Rejected->value,
            'note' => $note,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);
    }
}
