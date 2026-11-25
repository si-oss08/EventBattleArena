<?php

namespace Database\Factories;

use App\Enums\MatchStatus;
use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameMatch>
 */
class GameMatchFactory extends Factory
{
    protected $model = GameMatch::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory()->ongoing(),
            'round' => 1,
            'match_number' => fake()->unique()->numberBetween(1, 99),
            'bracket_position' => null,
            'team1_id' => Team::factory(),
            'team2_id' => Team::factory(),
            'team1_score' => null,
            'team2_score' => null,
            'winner_team_id' => null,
            'status' => MatchStatus::Scheduled->value,
            'scheduled_at' => now()->addDay(),
            'best_of' => 3,
            'next_match_id' => null,
            'notes' => null,
        ];
    }

    public function completed(int $team1Score = 2, int $team2Score = 1): static
    {
        return $this->state(function (array $attributes) use ($team1Score, $team2Score): array {
            return [
                'status' => MatchStatus::Completed->value,
                'team1_score' => $team1Score,
                'team2_score' => $team2Score,
                'winner_team_id' => $team1Score >= $team2Score ? $attributes['team1_id'] : $attributes['team2_id'],
            ];
        });
    }
}
