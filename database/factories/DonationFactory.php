<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'project_id' => null,
            'item_id' => null,
            'recurring_donation_id' => null,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'amount' => fake()->randomElement([5, 10, 20, 50]),
            'status' => 'betaald',
            'source' => fake()->randomElement([null, 'instagram', 'tiktok']),
        ];
    }

    // Donatie zonder account.
    public function guest(): static
    {
        return $this->state(fn () => ['user_id' => null]);
    }
}
