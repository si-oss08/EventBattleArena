<?php

namespace App\Services;

use App\Enums\MatchStatus;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BracketService
{
    public function generate(Tournament $tournament): void
    {
        if ($tournament->status !== TournamentStatus::Ongoing) {
            throw ValidationException::withMessages([
                'bracket' => 'Bracket hanya dapat dibuat saat turnamen berstatus Berlangsung.',
            ]);
        }

        if ($tournament->hasMatches()) {
            throw ValidationException::withMessages([
                'bracket' => 'Bracket turnamen ini sudah dibuat.',
            ]);
        }

        $teams = $tournament->approvedTeams()
            ->orderBy('registrations.created_at')
            ->get();

        if ($teams->count() < 2) {
            throw ValidationException::withMessages([
                'bracket' => 'Bracket membutuhkan minimal dua tim yang disetujui.',
            ]);
        }

        DB::transaction(function () use ($tournament, $teams): void {
            if ($tournament->format === TournamentFormat::RoundRobin) {
                $this->generateRoundRobin($tournament, $teams);

                return;
            }

            $this->generateElimination($tournament, $teams);
        });
    }

    /**
     * @param  Collection<int, Team>  $teams
     */
    private function generateRoundRobin(Tournament $tournament, Collection $teams): void
    {
        $number = 1;

        foreach ($teams as $index => $team) {
            foreach ($teams->slice($index + 1) as $opponent) {
                GameMatch::create([
                    'tournament_id' => $tournament->id,
                    'round' => 1,
                    'match_number' => $number++,
                    'bracket_position' => $number,
                    'team1_id' => $team->id,
                    'team2_id' => $opponent->id,
                    'status' => MatchStatus::Scheduled->value,
                    'best_of' => 3,
                ]);
            }
        }
    }

    /**
     * @param  Collection<int, Team>  $teams
     */
    private function generateElimination(Tournament $tournament, Collection $teams): void
    {
        $size = 2 ** (int) ceil(log($teams->count(), 2));
        $rounds = (int) log($size, 2);

        /** @var array<int, array<int, GameMatch>> $bracket */
        $bracket = [];

        for ($round = 1; $round <= $rounds; $round++) {
            $matchesInRound = (int) ($size / (2 ** $round));

            for ($position = 0; $position < $matchesInRound; $position++) {
                $bracket[$round][$position] = GameMatch::create([
                    'tournament_id' => $tournament->id,
                    'round' => $round,
                    'match_number' => $position + 1,
                    'bracket_position' => $position,
                    'status' => MatchStatus::Scheduled->value,
                    'best_of' => 3,
                ]);
            }
        }

        for ($round = 1; $round < $rounds; $round++) {
            foreach ($bracket[$round] as $position => $match) {
                $match->update([
                    'next_match_id' => $bracket[$round + 1][(int) floor($position / 2)]->id,
                ]);
                $bracket[$round][$position] = $match->fresh();
            }
        }

        foreach ($teams->values() as $index => $team) {
            $match = $bracket[1][(int) floor($index / 2)];

            $match->update([
                $index % 2 === 0 ? 'team1_id' : 'team2_id' => $team->id,
            ]);

            $bracket[1][(int) floor($index / 2)] = $match->fresh();
        }

        foreach ($bracket[1] as $match) {
            if ($match->team1_id === null xor $match->team2_id === null) {
                $winnerId = $match->team1_id ?? $match->team2_id;
                $this->advanceWinner($match->fresh(), $winnerId);
                $match->update([
                    'winner_team_id' => $winnerId,
                    'status' => MatchStatus::Completed->value,
                    'notes' => 'Lolos otomatis (bye).',
                ]);
            }
        }
    }

    public function advanceWinner(GameMatch $match, ?int $winnerId): void
    {
        if ($winnerId === null || $match->next_match_id === null) {
            return;
        }

        $next = GameMatch::query()->find($match->next_match_id);

        if ($next === null) {
            return;
        }

        $slot = $next->team1_id === null ? 'team1_id' : ($next->team2_id === null ? 'team2_id' : null);

        if ($slot !== null) {
            $next->update([$slot => $winnerId]);
        }
    }
}
