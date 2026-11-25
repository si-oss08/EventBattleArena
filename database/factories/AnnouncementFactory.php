<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tournament_id' => null,
            'title' => fake()->sentence(6),
            'body' => fake()->paragraph(3),
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => null,
        ]);
    }

    public function forTournament(Tournament $tournament): static
    {
        return $this->state(fn (array $attributes): array => [
            'tournament_id' => $tournament->id,
        ]);
    }
}
