<?php

namespace Database\Factories;

use App\Models\AquariumItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AquariumItem>
 */
class AquariumItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'item_id' => Item::factory(),
            'in_tank' => true,
        ];
    }
}
