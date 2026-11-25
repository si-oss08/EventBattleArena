<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\TeamMemberRole;
use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamMemberRequest;
use App\Http\Requests\UpdateTeamMemberRequest;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;

class TeamMemberController extends Controller
{
    use ResolvesParticipantTeam;

    public function store(StoreTeamMemberRequest $request, Team $team): RedirectResponse
    {
        $this->authorize('manageMembers', $team);

        $team->members()->create($request->validated());

        return back()->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function update(UpdateTeamMemberRequest $request, Team $team, TeamMember $member): RedirectResponse
    {
        $this->authorize('manageMembers', $team);

        abort_unless($member->team_id === $team->id, 404);

        $member->update($request->validated());

        return back()->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Team $team, TeamMember $member): RedirectResponse
    {
        $this->authorize('manageMembers', $team);

        abort_unless($member->team_id === $team->id, 404);

        if ($member->role === TeamMemberRole::Captain) {
            return back()->with('error', 'Anggota dengan peran kapten tidak dapat dihapus dari roster.');
        }

        $member->delete();

        return back()->with('success', 'Anggota berhasil dihapus dari roster.');
    }
}
