<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Voorbeeld van een feature test: hier gebruiken we wel de (test)database.
class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_gast_kan_doneren_zonder_account(): void
    {
        $donatie = Donation::factory()->guest()->create(['email' => 'gast@example.com']);

        $this->assertTrue($donatie->isGuest());
        $this->assertDatabaseHas('donations', ['email' => 'gast@example.com', 'user_id' => null]);
    }

    public function test_gekocht_diertje_staat_in_de_tank(): void
    {
        $user = User::factory()->create();
        $dier = Item::factory()->dier()->create();

        $user->aquarium()->attach($dier, ['in_tank' => true]);

        $this->assertTrue($user->aquarium->contains($dier));
        $this->assertTrue((bool) $user->aquarium->first()->pivot->in_tank);
    }

    public function test_nieuwe_gebruiker_is_supporter(): void
    {
        $user = User::factory()->create();

        $this->assertSame('supporter', $user->fresh()->role);
        $this->assertFalse($user->isBeheerder());
    }

    public function test_seeders_draaien_zonder_fouten(): void
    {
        $this->seed(DatabaseSeeder::class);

        $testUser = User::where('email', 'test@example.com')->first();

        $this->assertNotNull($testUser);
        $this->assertGreaterThan(0, $testUser->donations()->count());
        $this->assertGreaterThan(0, $testUser->aquariumItems()->count());
    }
}
