<?php

namespace App\Http\Controllers;

use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Services\StandingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TournamentController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', ''),
            'format' => (string) $request->query('format', ''),
        ];

        $tournaments = Tournament::query()
            ->published()
            ->withCount('approvedRegistrations')
            ->when($filters['q'] !== '', fn ($query) => $query->where('name', 'like', '%'.$filters['q'].'%'))
            ->when(
                in_array($filters['status'], TournamentStatus::values(), true),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->when(
                in_array($filters['format'], TournamentFormat::values(), true),
                fn ($query) => $query->where('format', $filters['format']),
            )
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'registration' THEN 2 WHEN 'completed' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('public/Tournaments/Index', [
            'tournaments' => $tournaments,
            'filters' => $filters,
            'statuses' => TournamentStatus::options(),
            'formats' => TournamentFormat::options(),
        ]);
    }

    public function show(Request $request, Tournament $tournament): Response
    {
        abort_unless($tournament->status->isPubliclyVisible(), 404);

        $tournament->load([
            'approvedRegistrations.team.members',
            'announcements' => fn ($query) => $query->published(),
        ]);

        $user = $request->user();
        $myTeam = $user?->team;

        $registration = $myTeam === null
            ? null
            : $tournament->registrations()->where('team_id', $myTeam->id)->first();

        return Inertia::render('public/Tournaments/Show', [
            'tournament' => $tournament,
            'teams' => $tournament->approvedRegistrations->pluck('team')->filter()->values(),
            'announcements' => $tournament->announcements,
            'myTeam' => $myTeam === null ? null : [
                'id' => $myTeam->id,
                'slug' => $myTeam->slug,
                'name' => $myTeam->name,
                'members_count' => $myTeam->members()->count(),
            ],
            'registration' => $registration,
            'canRegister' => $tournament->isRegistrationOpen()
                && $myTeam !== null
                && $registration === null
                && $myTeam->members()->count() >= 5
                && $tournament->approvedTeamCount() < $tournament->max_teams,
        ]);
    }

    public function bracket(Tournament $tournament): Response
    {
        abort_unless($tournament->status->isPubliclyVisible(), 404);

        $matches = $tournament->matches()
            ->with(['team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path', 'winner:id,name,slug,logo_path'])
            ->get();

        $maxRound = (int) $matches->max('round');

        $rounds = $matches
            ->groupBy('round')
            ->sortKeys()
            ->map(fn ($group, $round): array => [
                'round' => (int) $round,
                'label' => $this->roundLabel((int) $round, $maxRound),
                'matches' => $group->values(),
            ])
            ->values();

        return Inertia::render('public/Tournaments/Bracket', [
            'tournament' => $tournament,
            'rounds' => $rounds,
            'champion' => $tournament->champion(),
        ]);
    }

    public function standings(Tournament $tournament, StandingService $standingService): Response
    {
        abort_unless($tournament->status->isPubliclyVisible(), 404);

        return Inertia::render('public/Tournaments/Standings', [
            'tournament' => $tournament,
            'standings' => $standingService->forTournament($tournament),
            'completedMatches' => $tournament->matches()
                ->with(['team1:id,name', 'team2:id,name'])
                ->completed()
                ->orderByDesc('scheduled_at')
                ->limit(10)
                ->get(),
        ]);
    }

    private function roundLabel(int $round, int $maxRound): string
    {
        if ($maxRound === 0) {
            return 'Babak '.$round;
        }

        if ($round === $maxRound) {
            return 'Final';
        }

        if ($round === $maxRound - 1) {
            return 'Semifinal';
        }

        return 'Babak '.$round;
    }
}
