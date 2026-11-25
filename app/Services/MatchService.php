<?php

namespace App\Services;

use App\Enums\MatchStatus;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\GameMatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MatchService
{
    public function __construct(private readonly BracketService $bracketService) {}

    public function recordScore(GameMatch $match, int $team1Score, int $team2Score): void
    {
        if ($match->tournament->status === TournamentStatus::Completed) {
            throw ValidationException::withMessages([
                'score' => 'Turnamen sudah selesai dan skor tidak dapat diubah.',
            ]);
        }

        if ($team1Score < 0 || $team2Score < 0) {
            throw ValidationException::withMessages([
                'score' => 'Skor tidak boleh bernilai negatif.',
            ]);
        }

        $isElimination = in_array($match->tournament->format, [
            TournamentFormat::SingleElimination,
            TournamentFormat::DoubleElimination,
            TournamentFormat::GroupStage,
        ], true);

        if ($isElimination && $team1Score === $team2Score) {
            throw ValidationException::withMessages([
                'score' => 'Pertandingan eliminasi tidak boleh berakhir seri.',
            ]);
        }

        $winnerId = null;

        if ($team1Score > $team2Score) {
            $winnerId = $match->team1_id;
        } elseif ($team2Score > $team1Score) {
            $winnerId = $match->team2_id;
        }

        DB::transaction(function () use ($match, $team1Score, $team2Score, $winnerId): void {
            $match->update([
                'team1_score' => $team1Score,
                'team2_score' => $team2Score,
                'winner_team_id' => $winnerId,
                'status' => MatchStatus::Completed->value,
            ]);

            $this->bracketService->advanceWinner($match->fresh(), $winnerId);

            $maxRound = $match->tournament->matches()->max('round');

            if ($match->next_match_id === null && $match->round === $maxRound) {
                $match->tournament->update(['status' => TournamentStatus::Completed->value]);
            }
        });
    }

    public function markOngoing(GameMatch $match): void
    {
        if ($match->status === MatchStatus::Completed) {
            throw ValidationException::withMessages([
                'status' => 'Pertandingan sudah selesai.',
            ]);
        }

        $match->update(['status' => MatchStatus::Ongoing->value]);
    }
}
