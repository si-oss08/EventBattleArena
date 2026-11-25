<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTournamentRequest;
use App\Http\Requests\UpdateTournamentRequest;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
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
        ];

        $tournaments = Tournament::query()
            ->withCount(['approvedRegistrations', 'matches'])
            ->when($filters['q'] !== '', fn ($query) => $query->where('name', 'like', '%'.$filters['q'].'%'))
            ->when(
                in_array($filters['status'], TournamentStatus::values(), true),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/Tournaments/Index', [
            'tournaments' => $tournaments,
            'filters' => $filters,
            'statuses' => TournamentStatus::options(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/Tournaments/Create', [
            'formats' => TournamentFormat::options(),
            'statuses' => TournamentStatus::options(),
        ]);
    }

    public function store(StoreTournamentRequest $request): RedirectResponse
    {
        $tournament = Tournament::create($request->validated());

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Turnamen "'.$tournament->name.'" berhasil dibuat.');
    }

    public function edit(Tournament $tournament): Response
    {
        return Inertia::render('admin/Tournaments/Edit', [
            'tournament' => $tournament,
            'formats' => TournamentFormat::options(),
            'statuses' => TournamentStatus::options(),
        ]);
    }

    public function update(UpdateTournamentRequest $request, Tournament $tournament): RedirectResponse
    {
        $tournament->update($request->validated());

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Turnamen berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament): RedirectResponse
    {
        if ($tournament->matches()->exists()) {
            return back()->with('error', 'Turnamen yang sudah memiliki pertandingan tidak dapat dihapus.');
        }

        $name = $tournament->name;
        $tournament->delete();

        return redirect()
            ->route('admin.tournaments.index')
            ->with('success', 'Turnamen "'.$name.'" berhasil dihapus.');
    }

    public function winner(Tournament $tournament): Response
    {
        $final = $tournament->matches()
            ->where('status', 'completed')
            ->with(['team1.members', 'team2.members', 'winner.members'])
            ->orderByDesc('round')
            ->orderByDesc('match_number')
            ->first();

        $winner = $final?->winner;
        $runnerUp = $final === null
            ? null
            : ($final->team1_id === $winner?->id ? $final->team2 : $final->team1);

        return Inertia::render('admin/Tournaments/Winner', [
            'tournament' => $tournament,
            'final' => $final,
            'winner' => $winner,
            'runnerUp' => $runnerUp,
            'stats' => [
                'totalMatches' => $tournament->matches()->count(),
                'completedMatches' => $tournament->matches()->where('status', 'completed')->count(),
                'teams' => $tournament->approvedTeamCount(),
            ],
        ]);
    }
}
