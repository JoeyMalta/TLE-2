<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Schoonmaak '.fake()->city(),
            'description' => fake()->paragraph(),
            'location' => fake()->city(),
            'goal_amount' => fake()->randomElement([1000, 2500, 5000, 10000]),
        ];
    }
}
