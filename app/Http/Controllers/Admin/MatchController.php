<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MatchStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMatchScheduleRequest;
use App\Http\Requests\UpdateMatchScoreRequest;
use App\Models\GameMatch;
use App\Models\Tournament;
use App\Services\MatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MatchController extends Controller
{
    public function index(Request $request): Response
    {
        $tournaments = Tournament::query()
            ->where('status', '!=', 'draft')
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'registration' THEN 2 ELSE 3 END")
            ->orderByDesc('start_date')
            ->get(['id', 'name', 'slug', 'status']);

        $selected = $request->query('tournament');

        $tournament = $selected !== null && $selected !== ''
            ? $tournaments->firstWhere('slug', $selected)
            : $tournaments->first();

        $matches = $tournament === null
            ? collect()
            : GameMatch::query()
                ->where('tournament_id', $tournament->id)
                ->with(['team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path', 'winner:id,name'])
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

        $maxRound = $tournament === null ? 0 : (int) $matches->max('round');

        return Inertia::render('admin/Matches/Index', [
            'tournaments' => $tournaments,
            'tournament' => $tournament,
            'matches' => $matches,
            'roundLabels' => $matches
                ->groupBy('round')
                ->map(fn ($group, $round): string => $maxRound === 0
                    ? 'Babak '.$round
                    : ($round === $maxRound ? 'Final' : ($round === $maxRound - 1 ? 'Semifinal' : 'Babak '.$round)))
                ->all(),
            'statuses' => MatchStatus::options(),
        ]);
    }

    public function schedule(UpdateMatchScheduleRequest $request, GameMatch $match): RedirectResponse
    {
        $match->update(['scheduled_at' => $request->validated('scheduled_at')]);

        return back()->with('success', 'Jadwal pertandingan berhasil disimpan.');
    }

    public function score(UpdateMatchScoreRequest $request, GameMatch $match, MatchService $matchService): RedirectResponse
    {
        $matchService->recordScore(
            $match,
            $request->integer('team1_score'),
            $request->integer('team2_score'),
        );

        return back()->with('success', 'Skor pertandingan berhasil disimpan.');
    }
}
