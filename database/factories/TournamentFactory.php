<?php

namespace Database\Factories;

use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'MLBB '.fake()->unique()->city().' Championship';
        $start = fake()->dateTimeBetween('+2 weeks', '+6 weeks');

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraph(3),
            'format' => TournamentFormat::SingleElimination->value,
            'status' => TournamentStatus::Draft->value,
            'registration_start' => now()->subWeek(),
            'registration_end' => now()->addWeek(),
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+5 days'),
            'max_teams' => 8,
            'prize_pool' => fake()->randomElement([5000000, 10000000, 15000000, 25000000]),
            'rules' => 'Setiap tim wajib memiliki minimal 5 pemain. Pertandingan memakai format Best of 3.',
        ];
    }

    public function registration(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TournamentStatus::Registration->value,
            'registration_start' => now()->subDays(3),
            'registration_end' => now()->addDays(10),
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(20),
        ]);
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TournamentStatus::Ongoing->value,
            'registration_start' => now()->subMonth(),
            'registration_end' => now()->subDays(10),
            'start_date' => now()->subDays(3),
            'end_date' => now()->addDays(3),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TournamentStatus::Completed->value,
            'registration_start' => now()->subMonths(2),
            'registration_end' => now()->subMonth(),
            'start_date' => now()->subWeeks(3),
            'end_date' => now()->subWeeks(2),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => TournamentStatus::Cancelled->value,
        ]);
    }
}
