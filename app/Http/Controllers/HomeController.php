<?php

namespace App\Http\Controllers;

use App\Enums\TournamentStatus;
use App\Models\Announcement;
use App\Models\GameMatch;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $featured = Tournament::query()
            ->published()
            ->withCount('approvedRegistrations')
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'registration' THEN 2 WHEN 'completed' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return Inertia::render('public/Home', [
            'stats' => [
                'tournaments' => Tournament::query()->published()->count(),
                'teams' => Team::query()->count(),
                'matches' => GameMatch::query()->where('status', 'completed')->count(),
                'registrations' => Registration::query()->where('status', 'approved')->count(),
            ],
            'featured' => $featured,
            'announcements' => Announcement::query()
                ->published()
                ->with('tournament:id,name,slug')
                ->limit(3)
                ->get(),
            'ongoing' => Tournament::query()
                ->ongoing()
                ->withCount('approvedRegistrations')
                ->orderBy('start_date')
                ->limit(3)
                ->get(),
            'statusLabels' => TournamentStatus::options(),
        ]);
    }
}
