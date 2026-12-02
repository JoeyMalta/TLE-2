<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquariumTest extends TestCase
{
    use RefreshDatabase;

    public function test_munt_opvangen_geeft_een_munt_erbij(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/aquarium/coin')->assertOk()->assertJson(['coins' => 1]);
        $this->assertSame(1, $user->fresh()->coins);
    }

    public function test_gast_kan_geen_munten_verzamelen(): void
    {
        $this->postJson('/aquarium/coin')->assertUnauthorized();
    }

    public function test_vol_ei_heeft_geen_extra_munten_nodig(): void
    {
        $user = User::factory()->create(['coins' => User::EGG_COINS]);

        $this->actingAs($user)->postJson('/aquarium/coin')->assertJson(['coins' => User::EGG_COINS]);
    }

    public function test_dashboard_laat_het_ei_zien(): void
    {
        $user = User::factory()->create(['coins' => 7]);
        $item = Item::factory()->create(['type' => 'dier']);
        $user->aquariumItems()->create(['item_id' => $item->id]);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Special egg')->assertSee('Drop food');
    }

    public function test_vol_ei_komt_uit_na_een_donatie(): void
    {
        $user = User::factory()->create(['coins' => User::EGG_COINS]);
        Item::factory()->create(['type' => 'dier', 'name' => 'Hammerhead']);

        $this->actingAs($user)->get('/payment?egg=1')->assertSee('Your egg is ready');

        $this->actingAs($user)->post('/payment', ['amount' => 5, 'payment_method' => 'iDEAL', 'egg' => 1])
            ->assertRedirect(route('payment.success'));

        $this->assertSame(0, $user->fresh()->coins);
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id]);
        $this->actingAs($user)->get('/payment-success')->assertSee('Your egg hatched! A Hammerhead');
    }

    public function test_ei_dat_nog_niet_vol_is_komt_niet_uit(): void
    {
        $user = User::factory()->create(['coins' => 10]);
        Item::factory()->create(['type' => 'dier']);

        $this->actingAs($user)->get('/payment?egg=1')->assertDontSee('Your egg is ready');
        $this->actingAs($user)->post('/payment', ['amount' => 5, 'payment_method' => 'iDEAL', 'egg' => 1]);

        $this->assertSame(10, $user->fresh()->coins);
        $this->assertDatabaseCount('aquarium_items', 0);
    }

    public function test_uit_het_ei_komt_het_speciale_diertje(): void
    {
        $user = User::factory()->create(['coins' => User::EGG_COINS]);
        Item::factory()->create(['type' => 'dier', 'name' => 'Hammerhead']);
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->actingAs($user)->post('/payment', ['amount' => 5, 'payment_method' => 'iDEAL', 'egg' => 1]);

        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'item_id' => $goud->id]);
    }

    public function test_speciaal_diertje_is_niet_te_koop(): void
    {
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->get('/shop')->assertOk()->assertDontSee('Golden Fishy');
        $this->get('/adopt/' . $goud->id)->assertNotFound();
        $this->post('/payment', ['item_id' => $goud->id, 'name' => 'Jan', 'email' => 'jan@example.com', 'payment_method' => 'iDEAL'])
            ->assertSessionHasErrors('item_id');
    }
}
