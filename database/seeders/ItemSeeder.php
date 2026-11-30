<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // Nepdata voor de shop. Vervang dit door de echte diertjes en decoratie zodra die bekend zijn.
    public function run(): void
    {
        Item::factory()->count(8)->dier()->create();
        Item::factory()->count(2)->dier()->limited()->create();
        Item::factory()->count(4)->create(['type' => 'decoratie']);
        Item::factory()->count(2)->create(['type' => 'achtergrond']);
    }
}
