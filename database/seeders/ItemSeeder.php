<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // De diertjes uit de hi-fi van de store. Plaatjes staan in public/images.
    public function run(): void
    {
        $dieren = [
            ['name' => 'Fishy', 'price' => 5, 'image' => 'images/fishy.png',
                'description' => 'Small tropical fish swim together in big groups called schools, so they are safer from predators.'],
            ['name' => 'Jellyfish', 'price' => 10, 'image' => 'images/jellyfish.png',
                'description' => 'Jellyfish have no brain, no heart and no bones, and they are about 95% water.'],
            ['name' => 'Sting Ray', 'price' => 15, 'image' => 'images/stingray.png',
                'description' => 'Sting rays are related to sharks. Their skeleton is made of cartilage, just like your ears.'],
            ['name' => 'Hammerhead', 'price' => 25, 'image' => 'images/hammerhead.png',
                'description' => 'The wide head of a hammerhead helps it to look around and to find food hidden in the sand.'],
            ['name' => 'Whaleshark', 'price' => 50, 'image' => 'images/whaleshark.png',
                'description' => 'The whale shark is the biggest fish in the world, but it only eats tiny plankton.'],
        ];

        foreach ($dieren as $tier => $dier) {
            Item::create($dier + ['type' => 'dier', 'tier' => $tier + 1]);
        }

        // Speciaal diertje: niet te koop, komt alleen uit het ei in je aquarium.
        Item::create([
            'name' => 'Golden Fishy',
            'type' => 'dier',
            'tier' => 6,
            'price' => 0,
            'is_limited' => true,
            'image' => 'images/golden-fishy.png',
            'description' => 'A very rare golden fish. You can only get it by hatching a special egg.',
        ]);

        // Nepdata voor decoratie en achtergronden, die zijn er nog niet echt.
        Item::factory()->count(4)->create(['type' => 'decoratie']);
        Item::factory()->count(2)->create(['type' => 'achtergrond']);
    }
}
