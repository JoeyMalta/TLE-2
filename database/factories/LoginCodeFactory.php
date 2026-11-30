<?php

namespace Database\Factories;

use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LoginCode>
 */
class LoginCodeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'code' => (string) fake()->numberBetween(100000, 999999),
            'expires_at' => now()->addMinutes(15),
            'used_at' => null,
        ];
    }
}
