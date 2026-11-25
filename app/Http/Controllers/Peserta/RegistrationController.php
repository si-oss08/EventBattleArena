<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RegistrationController extends Controller
{
    use ResolvesParticipantTeam;

    public function index(Request $request): Response
    {
        $team = $this->teamFor($request->user());
        $registeredIds = $team === null
            ? collect()
            : $team->registrations->pluck('tournament_id');

        $openTournaments = Tournament::query()
            ->registrationOpen()
            ->withCount('approvedRegistrations')
            ->when($registeredIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $registeredIds))
            ->orderBy('registration_end')
            ->get();

        return Inertia::render('peserta/Registrations/Index', [
            'team' => $team,
            'openTournaments' => $openTournaments,
            'summary' => [
                'pending' => $team?->registrations->where('status', RegistrationStatus::Pending)->count() ?? 0,
                'approved' => $team?->registrations->where('status', RegistrationStatus::Approved)->count() ?? 0,
                'rejected' => $team?->registrations->where('status', RegistrationStatus::Rejected)->count() ?? 0,
            ],
        ]);
    }

    public function store(StoreRegistrationRequest $request, RegistrationService $registrationService): RedirectResponse
    {
        $team = Team::query()->findOrFail($request->integer('team_id'));

        $this->authorize('create', [Registration::class, $team->id]);

        $tournament = Tournament::query()->findOrFail($request->integer('tournament_id'));

        $registrationService->register($team, $tournament);

        return back()->with('success', 'Pendaftaran terkirim dan menunggu verifikasi admin.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $this->authorize('delete', $registration);

        $registration->delete();

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
