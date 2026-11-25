<?php

namespace Database\Factories;

use App\Enums\TeamMemberRole;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'user_id' => null,
            'name' => fake()->name(),
            'nickname' => fake()->unique()->userName(),
            'mlbb_id' => (string) fake()->unique()->numberBetween(10000000, 99999999),
            'role' => TeamMemberRole::Main->value,
        ];
    }

    public function captain(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => TeamMemberRole::Captain->value,
        ]);
    }

    public function substitute(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => TeamMemberRole::Substitute->value,
        ]);
    }
}
