<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Concerns\ResolvesParticipantTeam;
use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    use ResolvesParticipantTeam;

    public function index(Request $request): Response
    {
        $team = $this->teamFor($request->user());
        $items = collect();

        if ($team !== null) {
            foreach ($team->registrations as $registration) {
                $items->push([
                    'type' => 'registration',
                    'title' => 'Pendaftaran '.$registration->tournament?->name,
                    'description' => 'Status pendaftaran: '.$registration->status_label.'.',
                    'badge' => $registration->status_badge,
                    'at' => $registration->updated_at?->toIso8601String(),
                ]);
            }

            $matches = GameMatch::query()
                ->where(fn ($query) => $query->where('team1_id', $team->id)->orWhere('team2_id', $team->id))
                ->where('status', 'completed')
                ->with(['tournament:id,name', 'team1:id,name', 'team2:id,name'])
                ->orderByDesc('updated_at')
                ->limit(10)
                ->get();

            foreach ($matches as $match) {
                $opponent = $match->team1_id === $team->id ? $match->team2 : $match->team1;
                $won = $match->winner_team_id === $team->id;

                $items->push([
                    'type' => 'match',
                    'title' => 'Hasil pertandingan vs '.($opponent?->name ?? 'TBD'),
                    'description' => ($won ? 'Menang' : 'Kalah').' dengan skor '
                        .$match->team1_score.' - '.$match->team2_score
                        .' pada '.$match->tournament?->name.'.',
                    'badge' => $won
                        ? 'border-arena-accent/40 bg-arena-accent/10 text-arena-accent'
                        : 'border-arena-danger/40 bg-arena-danger/10 text-arena-danger',
                    'at' => $match->updated_at?->toIso8601String(),
                ]);
            }
        }

        return Inertia::render('peserta/Notifications/Index', [
            'team' => $team,
            'items' => $items->sortByDesc('at')->values(),
        ]);
    }
}
