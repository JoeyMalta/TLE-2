<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->word()),
            'type' => fake()->randomElement(['dier', 'decoratie', 'achtergrond']),
            'description' => fake()->sentence(),
            'tier' => fake()->numberBetween(1, 3),
            'price' => fake()->randomElement([5, 10, 20, 50]),
            'is_limited' => false,
            'image' => null,
        ];
    }

    public function dier(): static
    {
        return $this->state(fn () => ['type' => 'dier']);
    }

    public function limited(): static
    {
        return $this->state(fn () => ['is_limited' => true]);
    }
}
