<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Registration;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    use ResolvesParticipantTeam;

    public function index(Request $request): Response
    {
        $team = $this->teamFor($request->user());

        $upcoming = collect();
        $results = collect();

        if ($team !== null) {
            $matches = GameMatch::query()
                ->where(fn ($query) => $query->where('team1_id', $team->id)->orWhere('team2_id', $team->id))
                ->with(['tournament:id,name,slug', 'team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path']);

            $upcoming = (clone $matches)
                ->where('status', 'scheduled')
                ->orderBy('scheduled_at')
                ->limit(5)
                ->get();

            $results = (clone $matches)
                ->where('status', 'completed')
                ->orderByDesc('scheduled_at')
                ->limit(5)
                ->get();
        }

        $registrationSummary = $team === null
            ? ['pending' => 0, 'approved' => 0, 'rejected' => 0]
            : Registration::query()
                ->where('team_id', $team->id)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->all();

        return Inertia::render('peserta/Dashboard', [
            'team' => $team,
            'upcoming' => $upcoming,
            'results' => $results,
            'stats' => [
                'members' => $team?->members->count() ?? 0,
                'registrations' => [
                    'pending' => (int) ($registrationSummary['pending'] ?? 0),
                    'approved' => (int) ($registrationSummary['approved'] ?? 0),
                    'rejected' => (int) ($registrationSummary['rejected'] ?? 0),
                ],
                'wins' => $results->filter(fn (GameMatch $match): bool => $match->winner_team_id === $team?->id)->count(),
                'played' => $results->count(),
            ],
        ]);
    }
}
