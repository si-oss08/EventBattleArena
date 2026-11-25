<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Tournament;
use App\Services\StandingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, StandingService $standingService): Response
    {
        $tournaments = Tournament::query()->orderByDesc('start_date')->get(['id', 'name', 'slug', 'status']);
        $selected = $request->query('tournament');
        $tournament = $selected !== null && $selected !== ''
            ? $tournaments->firstWhere('slug', $selected)
            : $tournaments->first();

        $summary = null;

        if ($tournament !== null) {
            $counts = Registration::query()
                ->where('tournament_id', $tournament->id)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $summary = [
                'registrations' => [
                    'pending' => (int) ($counts[RegistrationStatus::Pending->value] ?? 0),
                    'approved' => (int) ($counts[RegistrationStatus::Approved->value] ?? 0),
                    'rejected' => (int) ($counts[RegistrationStatus::Rejected->value] ?? 0),
                ],
                'matches' => GameMatch::query()->where('tournament_id', $tournament->id)->count(),
                'completedMatches' => GameMatch::query()
                    ->where('tournament_id', $tournament->id)
                    ->where('status', 'completed')
                    ->count(),
                'approvedTeams' => $tournament->approvedTeamCount(),
                'champion' => $tournament->champion(),
            ];
        }

        return Inertia::render('admin/Reports/Index', [
            'tournaments' => $tournaments,
            'tournament' => $tournament,
            'summary' => $summary,
            'standings' => $tournament === null ? [] : $standingService->forTournament($tournament),
            'recentMatches' => $tournament === null
                ? []
                : GameMatch::query()
                    ->where('tournament_id', $tournament->id)
                    ->where('status', 'completed')
                    ->with(['team1:id,name', 'team2:id,name', 'winner:id,name'])
                    ->latest('updated_at')
                    ->limit(10)
                    ->get(),
        ]);
    }

    public function export(Tournament $tournament, StandingService $standingService): StreamedResponse
    {
        $standings = $standingService->forTournament($tournament);

        return response()->streamDownload(function () use ($standings): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['Peringkat', 'Tim', 'Kota', 'Main', 'Menang', 'Kalah', 'Poin', 'Skor Masuk', 'Skor Kemasukan', 'Selisih']);

            foreach ($standings as $index => $row) {
                fputcsv($handle, [
                    $index + 1,
                    $row['team']->name,
                    $row['team']->city,
                    $row['played'],
                    $row['wins'],
                    $row['losses'],
                    $row['points'],
                    $row['score_for'],
                    $row['score_against'],
                    $row['difference'],
                ]);
            }

            fclose($handle);
        }, 'laporan-'.$tournament->slug.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
