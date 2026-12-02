<?php

namespace Database\Factories;

use App\Models\RecurringDonation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecurringDonation>
 */
class RecurringDonationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => fake()->randomElement([5, 10, 15]),
            'frequency' => fake()->randomElement(['maand', 'jaar']),
            'status' => 'actief',
        ];
    }
}
