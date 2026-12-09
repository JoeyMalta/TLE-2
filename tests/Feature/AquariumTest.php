<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquariumTest extends TestCase
{
    use RefreshDatabase;

    public function test_dagelijks_voer_kan_een_keer_per_dag(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/aquarium/daily-food')->assertOk()->assertJson(['food' => User::DAILY_FOOD]);
        // nog een keer op dezelfde dag: niks erbij
        $this->actingAs($user)->postJson('/aquarium/daily-food')->assertJson(['food' => User::DAILY_FOOD]);

        // morgen weer
        $this->travel(1)->days();
        $this->actingAs($user)->postJson('/aquarium/daily-food')->assertJson(['food' => User::DAILY_FOOD * 2]);
    }

    public function test_voer_geven_kost_voer(): void
    {
        $user = User::factory()->create(['food' => 1]);

        $this->actingAs($user)->postJson('/aquarium/feed')->assertOk()->assertJson(['food' => 0]);
        $this->actingAs($user)->postJson('/aquarium/feed')->assertStatus(422);

        $this->assertSame(1, $user->fresh()->coins_waiting);
    }

    public function test_munt_opvangen_kan_alleen_na_voeren(): void
    {
        $user = User::factory()->create(['food' => 1]);

        // nog geen voer gegeven: geen munt
        $this->actingAs($user)->postJson('/aquarium/coin')->assertOk()->assertJson(['coins' => 0]);

        $this->actingAs($user)->postJson('/aquarium/feed');
        $this->actingAs($user)->postJson('/aquarium/coin')->assertJson(['coins' => 1]);

        // maar één munt per brokje voer
        $this->actingAs($user)->postJson('/aquarium/coin')->assertJson(['coins' => 1]);
        $this->assertSame(1, $user->fresh()->coins);
    }

    public function test_gast_kan_niet_voeren_of_munten_verzamelen(): void
    {
        $this->postJson('/aquarium/daily-food')->assertUnauthorized();
        $this->postJson('/aquarium/feed')->assertUnauthorized();
        $this->postJson('/aquarium/coin')->assertUnauthorized();
        $this->post('/aquarium/hatch')->assertRedirect(route('login'));
    }

    public function test_vol_ei_heeft_geen_extra_munten_nodig(): void
    {
        $user = User::factory()->create(['coins' => User::EGG_COINS, 'coins_waiting' => 1]);

        $this->actingAs($user)->postJson('/aquarium/coin')->assertJson(['coins' => User::EGG_COINS]);
    }

    public function test_dashboard_laat_zien_welk_diertje_in_het_ei_zit(): void
    {
        $user = User::factory()->create(['coins' => 7]);
        $item = Item::factory()->create(['type' => 'dier']);
        Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);
        $user->aquariumItems()->create(['item_id' => $item->id]);

        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertSee('Golden Fishy egg')
            ->assertSee("Collect today's food", false)
            ->assertSee('Drop food')
            ->assertDontSee('Hatch it with a donation');
    }

    public function test_vol_ei_openen_is_gratis_en_je_weet_wat_eruit_komt(): void
    {
        $user = User::factory()->create(['coins' => User::EGG_COINS]);
        Item::factory()->create(['type' => 'dier', 'name' => 'Hammerhead']);
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->actingAs($user)->post('/aquarium/hatch')->assertRedirect(route('dashboard'));

        $this->assertSame(0, $user->fresh()->coins);
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'item_id' => $goud->id]);
        // je hoeft er niet voor te doneren
        $this->assertDatabaseCount('donations', 0);

        $this->actingAs($user)->get('/dashboard')->assertSee('Your egg hatched! Golden Fishy');
    }

    public function test_demo_binnen_een_minuut_geeft_geen_too_many_requests(): void
    {
        // elke route heeft een eigen teller: veel voeren en munten vangen blokkeert het ei niet
        $user = User::factory()->create(['coins' => 20]);
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->actingAs($user)->postJson('/aquarium/daily-food')->assertOk();
        for ($i = 0; $i < User::DAILY_FOOD; $i++) {
            $this->actingAs($user)->postJson('/aquarium/feed')->assertOk();
            $this->actingAs($user)->postJson('/aquarium/coin')->assertOk();
        }

        $this->actingAs($user)->post('/aquarium/hatch')->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'item_id' => $goud->id]);
    }

    public function test_ei_dat_nog_niet_vol_is_gaat_niet_open(): void
    {
        $user = User::factory()->create(['coins' => 10]);
        Item::factory()->create(['type' => 'dier', 'is_limited' => true]);

        $this->actingAs($user)->post('/aquarium/hatch')->assertRedirect(route('dashboard'));

        $this->assertSame(10, $user->fresh()->coins);
        $this->assertDatabaseCount('aquarium_items', 0);
    }

    public function test_ei_geeft_eerst_een_speciaal_diertje_dat_je_nog_niet_hebt(): void
    {
        $user = User::factory()->create();
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true, 'tier' => 6]);
        $zilver = Item::factory()->create(['type' => 'dier', 'name' => 'Silver Ray', 'is_limited' => true, 'tier' => 7]);

        $this->assertTrue($user->dierInHetEi()->is($goud));

        $user->aquariumItems()->create(['item_id' => $goud->id]);
        $this->assertTrue($user->dierInHetEi()->is($zilver));
    }

    public function test_speciaal_diertje_is_niet_te_koop(): void
    {
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->get('/shop')->assertOk()->assertDontSee('Golden Fishy');
        $this->get('/adopt/' . $goud->id)->assertNotFound();
        $this->post('/payment', ['item_id' => $goud->id, 'name' => 'Jan', 'email' => 'jan@example.com', 'payment_method' => 'iDEAL'])
            ->assertSessionHasErrors('item_id');
    }

    // Hieronder de oude ei-flow: uitbroeden met een donatie. Het aquarium linkt er niet meer naartoe
    // (het ei is nu gratis), maar de code staat nog in DonationController.
    // Weghalen samen met die code (eiIsVol en broedEiUit) en het ei-blok in payment en payment-success.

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
}
