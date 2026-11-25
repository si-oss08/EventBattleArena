<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\TeamMemberRole;
use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    use ResolvesParticipantTeam;

    public function index(Request $request): Response
    {
        return Inertia::render('peserta/Teams/Index', [
            'team' => $this->teamFor($request->user()),
        ]);
    }

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()->team()->exists()) {
            return redirect()->route('peserta.teams.edit', $request->user()->team);
        }

        return Inertia::render('peserta/Teams/Create');
    }

    public function store(StoreTeamRequest $request, TeamService $teamService): RedirectResponse
    {
        $team = $teamService->createForCaptain($request->user(), $request->validated(), $request->file('logo'));

        return redirect()
            ->route('peserta.teams.edit', $team)
            ->with('success', 'Tim berhasil dibuat. Lengkapi roster minimal 5 anggota sebelum mendaftar turnamen.');
    }

    public function edit(Request $request, Team $team): Response
    {
        $this->authorize('update', $team);

        $team->load(['members' => fn ($query) => $query->orderBy('name')]);

        return Inertia::render('peserta/Teams/Edit', [
            'team' => $team,
            'roles' => TeamMemberRole::options(),
        ]);
    }

    public function update(UpdateTeamRequest $request, Team $team, TeamService $teamService): RedirectResponse
    {
        $this->authorize('update', $team);

        $teamService->update($team, $request->validated(), $request->file('logo'));

        return back()->with('success', 'Data tim berhasil diperbarui.');
    }
}
