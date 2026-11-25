<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Enums\TournamentStatus;
use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $months = collect(range(5, 0))->map(fn (int $offset) => now()->subMonths($offset));

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'tournaments' => Tournament::query()->count(),
                'activeTournaments' => Tournament::query()->ongoing()->count(),
                'teams' => Team::query()->count(),
                'pendingRegistrations' => Registration::query()
                    ->where('status', RegistrationStatus::Pending->value)
                    ->count(),
                'completedMatches' => GameMatch::query()->where('status', 'completed')->count(),
            ],
            'statusChart' => [
                'labels' => collect(TournamentStatus::cases())->map(fn (TournamentStatus $status): string => $status->label())->values(),
                'data' => collect(TournamentStatus::cases())
                    ->map(fn (TournamentStatus $status): int => Tournament::query()->where('status', $status->value)->count())
                    ->values(),
            ],
            'registrationChart' => [
                'labels' => $months->map(fn ($month): string => $month->translatedFormat('M Y'))->values(),
                'data' => $months->map(
                    fn ($month): int => Registration::query()
                        ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                        ->count()
                )->values(),
            ],
            'pendingRegistrations' => Registration::query()
                ->where('status', RegistrationStatus::Pending->value)
                ->with(['team:id,name,slug', 'tournament:id,name,slug'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentTournaments' => Tournament::query()
                ->withCount('approvedRegistrations')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
