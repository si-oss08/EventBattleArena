<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BracketController extends Controller
{
    public function show(Tournament $tournament): Response
    {
        $matches = $tournament->matches()
            ->with(['team1:id,name,slug,logo_path', 'team2:id,name,slug,logo_path', 'winner:id,name,slug,logo_path'])
            ->get();

        $maxRound = (int) $matches->max('round');

        return Inertia::render('admin/Brackets/Show', [
            'tournament' => $tournament,
            'teams' => $tournament->approvedTeams()->orderBy('name')->get(['teams.id', 'teams.name', 'teams.slug']),
            'rounds' => $matches
                ->groupBy('round')
                ->sortKeys()
                ->map(fn ($group, $round): array => [
                    'round' => (int) $round,
                    'label' => $maxRound === 0
                        ? 'Babak '.$round
                        : ($round === $maxRound ? 'Final' : ($round === $maxRound - 1 ? 'Semifinal' : 'Babak '.$round)),
                    'matches' => $group->values(),
                ])
                ->values(),
            'hasBracket' => $matches->isNotEmpty(),
            'canGenerate' => $tournament->status->value === 'ongoing' && $matches->isEmpty(),
        ]);
    }

    public function generate(Tournament $tournament, BracketService $bracketService): RedirectResponse
    {
        $bracketService->generate($tournament);

        return back()->with('success', 'Bracket berhasil dibuat otomatis.');
    }
}
