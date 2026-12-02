<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Doneren met een gesimuleerde betaling.
class DonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_laat_de_diertjes_zien(): void
    {
        Item::factory()->dier()->create(['name' => 'Jellyfish']);

        $this->get('/shop')->assertOk()->assertSee('Jellyfish')->assertSee('Choose an amount');
    }

    public function test_adopteer_en_betaalpagina_werken(): void
    {
        $item = Item::factory()->dier()->create(['name' => 'Jellyfish']);

        $this->get('/adopt')->assertOk()->assertSee('Jellyfish');
        $this->get('/adopt/' . $item->id)->assertOk();
        $this->get('/payment?item=' . $item->id . '&pet_name=Gary')->assertOk()->assertSee('Gary');
        $this->get('/payment')->assertOk()->assertSee('Choose an amount');
    }

    public function test_gast_kan_een_diertje_adopteren(): void
    {
        $item = Item::factory()->dier()->create(['name' => 'Jellyfish', 'price' => 10]);

        $this->post('/payment', [
            'item_id' => $item->id,
            'pet_name' => 'Gary',
            'name' => 'Gast',
            'email' => 'gast@example.com',
            'payment_method' => 'iDEAL',
        ])->assertRedirect('/payment-success');

        $donation = Donation::first();
        $this->assertNull($donation->user_id);
        $this->assertEquals('10.00', $donation->amount);
        $this->assertEquals('betaald', $donation->status);

        $this->get('/payment-success')->assertOk()->assertSee('Jellyfish (Gary)')->assertSee('iDEAL');
    }

    public function test_gast_moet_naam_en_email_invullen(): void
    {
        $this->post('/payment', ['amount' => 5, 'payment_method' => 'iDEAL'])
            ->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_ingelogd_diertje_komt_in_je_aquarium(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->dier()->create(['price' => 25]);

        $this->actingAs($user)->post('/payment', [
            'item_id' => $item->id,
            'pet_name' => 'Henk',
            'payment_method' => 'PayPal',
        ])->assertRedirect('/payment-success');

        $this->assertDatabaseHas('donations', ['user_id' => $user->id, 'item_id' => $item->id, 'email' => $user->email]);
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'item_id' => $item->id, 'pet_name' => 'Henk']);

        $this->get('/dashboard')->assertOk()->assertSee('Henk');
    }

    public function test_prijs_van_een_diertje_kan_je_niet_aanpassen(): void
    {
        $item = Item::factory()->dier()->create(['price' => 50]);

        $this->post('/payment', [
            'item_id' => $item->id,
            'amount' => 1,
            'name' => 'Slimmerik',
            'email' => 'slim@example.com',
            'payment_method' => 'iDEAL',
        ]);

        $this->assertEquals('50.00', Donation::first()->amount);
    }

    public function test_doneren_met_eigen_bedrag(): void
    {
        $this->post('/payment', [
            'amount' => 7,
            'name' => 'Gast',
            'email' => 'gast@example.com',
            'payment_method' => 'Apple Pay',
        ])->assertRedirect('/payment-success');

        $this->assertDatabaseHas('donations', ['item_id' => null, 'amount' => 7]);
        $this->get('/payment-success')->assertOk()->assertSee('Donation')->assertSee('7,00');
    }

    public function test_onbekende_betaalmethode_mag_niet(): void
    {
        $this->post('/payment', [
            'amount' => 7, 'name' => 'Gast', 'email' => 'gast@example.com', 'payment_method' => 'Bitcoin',
        ])->assertSessionHasErrors('payment_method');
    }

    public function test_payment_success_zonder_donatie_gaat_naar_home(): void
    {
        $this->get('/payment-success')->assertRedirect('/');
    }

    public function test_je_ziet_alleen_je_eigen_aankoopgeschiedenis(): void
    {
        $user = User::factory()->create();
        Donation::factory()->create(['user_id' => $user->id, 'amount' => 12]);
        Donation::factory()->create(['amount' => 99]);

        $this->actingAs($user)->get('/purchase-history')->assertOk()->assertSee('12,00')->assertDontSee('99,00');
    }
}
