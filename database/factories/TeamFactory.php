<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Team>
 */
class TeamFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city().' '.fake()->randomElement(['Dragons', 'Tigers', 'Phoenix', 'Wolves', 'Vipers', 'Falcons']);

        return [
            'captain_id' => User::factory()->captain(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 9999),
            'city' => fake()->city(),
            'description' => fake()->sentence(12),
            'logo_path' => null,
        ];
    }
}
