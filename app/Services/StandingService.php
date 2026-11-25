<?php

namespace App\Services;

use App\Enums\MatchStatus;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Collection;

class StandingService
{
    /**
     * @return Collection<int, array{team: Team, played: int, wins: int, losses: int, points: int, score_for: int, score_against: int, difference: int}>
     */
    public function forTournament(Tournament $tournament): Collection
    {
        $matches = $tournament->matches()
            ->with(['team1', 'team2'])
            ->where('status', MatchStatus::Completed->value)
            ->whereNotNull('team1_id')
            ->whereNotNull('team2_id')
            ->whereNotNull('team1_score')
            ->whereNotNull('team2_score')
            ->whereNull('notes')
            ->get();

        $teams = $tournament->approvedTeams()->get()
            ->merge(
                $matches->flatMap(fn ($match) => array_filter([$match->team1, $match->team2]))
            )
            ->unique('id')
            ->values();

        $table = $teams->mapWithKeys(function (Team $team): array {
            return [$team->id => [
                'team' => $team,
                'played' => 0,
                'wins' => 0,
                'losses' => 0,
                'points' => 0,
                'score_for' => 0,
                'score_against' => 0,
                'difference' => 0,
            ]];
        });

        foreach ($matches as $match) {
            if (! isset($table[$match->team1_id], $table[$match->team2_id])) {
                continue;
            }

            $row1 = $table[$match->team1_id];
            $row2 = $table[$match->team2_id];

            $row1['played']++;
            $row2['played']++;
            $row1['score_for'] += $match->team1_score;
            $row1['score_against'] += $match->team2_score;
            $row2['score_for'] += $match->team2_score;
            $row2['score_against'] += $match->team1_score;

            if ($match->team1_score > $match->team2_score) {
                $row1['wins']++;
                $row2['losses']++;
                $row1['points'] += 3;
            } elseif ($match->team2_score > $match->team1_score) {
                $row2['wins']++;
                $row1['losses']++;
                $row2['points'] += 3;
            } else {
                $row1['points']++;
                $row2['points']++;
            }

            $row1['difference'] = $row1['score_for'] - $row1['score_against'];
            $row2['difference'] = $row2['score_for'] - $row2['score_against'];

            $table[$match->team1_id] = $row1;
            $table[$match->team2_id] = $row2;
        }

        return $table->values()
            ->sortBy([
                ['points', 'desc'],
                ['difference', 'desc'],
                ['score_for', 'desc'],
                ['team.name', 'asc'],
            ])
            ->values();
    }
}
