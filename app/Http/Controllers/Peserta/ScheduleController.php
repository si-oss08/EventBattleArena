<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    use ResolvesParticipantTeam;

    public function index(Request $request): Response
    {
        $team = $this->teamFor($request->user());

        $matches = $team === null
            ? collect()
            : GameMatch::query()
                ->where(fn ($query) => $query->where('team1_id', $team->id)->orWhere('team2_id', $team->id))
                ->where('status', 'scheduled')
                ->with(['tournament:id,name,slug', 'team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path'])
                ->orderByRaw('scheduled_at IS NULL')
                ->orderBy('scheduled_at')
                ->get();

        return Inertia::render('peserta/Schedule/Index', [
            'team' => $team,
            'matches' => $matches,
        ]);
    }

    public function history(Request $request): Response
    {
        $team = $this->teamFor($request->user());

        $matches = $team === null
            ? collect()
            : GameMatch::query()
                ->where(fn ($query) => $query->where('team1_id', $team->id)->orWhere('team2_id', $team->id))
                ->where('status', 'completed')
                ->with(['tournament:id,name,slug', 'team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path', 'winner:id,name'])
                ->orderByDesc('scheduled_at')
                ->get();

        return Inertia::render('peserta/Schedule/History', [
            'team' => $team,
            'matches' => $matches,
        ]);
    }
}
