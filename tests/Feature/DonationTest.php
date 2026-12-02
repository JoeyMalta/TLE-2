<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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

    // Stripe test mode: we doen alsof Stripe antwoordt met Http::fake, zo gaat er in de test niks naar Stripe.
    public function test_met_stripe_ga_je_naar_de_betaalpagina_van_stripe(): void
    {
        config(['services.stripe.secret' => 'sk_test_nep']);
        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']),
        ]);

        $this->post('/payment', ['amount' => 7, 'name' => 'Gast', 'email' => 'gast@example.com'])
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_1');

        // nog niet betaald, dus ook nog geen bon
        $this->assertEquals('open', Donation::first()->status);
        $this->get('/payment-success')->assertRedirect('/payment');
    }

    public function test_terug_van_stripe_na_betalen_is_de_donatie_betaald(): void
    {
        config(['services.stripe.secret' => 'sk_test_nep']);
        $user = User::factory()->create();
        $item = Item::factory()->dier()->create(['name' => 'Jellyfish', 'price' => 10]);

        Http::fake([
            'api.stripe.com/v1/checkout/sessions/cs_test_1*' => Http::response([
                'payment_status' => 'paid',
                'metadata' => ['donation_id' => '1'],
                'payment_intent' => ['payment_method' => ['type' => 'ideal']],
            ]),
            'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']),
        ]);

        $this->actingAs($user)->post('/payment', ['item_id' => $item->id, 'pet_name' => 'Gary']);
        $this->assertDatabaseCount('aquarium_items', 0);

        $this->get('/payment-success?session_id=cs_test_1')->assertOk()->assertSee('Jellyfish (Gary)')->assertSee('iDEAL');

        $this->assertEquals('betaald', Donation::first()->status);
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'pet_name' => 'Gary']);

        // pagina verversen geeft geen tweede diertje
        $this->get('/payment-success?session_id=cs_test_1')->assertOk();
        $this->assertDatabaseCount('aquarium_items', 1);
    }

    public function test_annuleren_bij_stripe(): void
    {
        config(['services.stripe.secret' => 'sk_test_nep']);
        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']),
        ]);

        $this->post('/payment', ['amount' => 7, 'name' => 'Gast', 'email' => 'gast@example.com']);

        $this->get('/payment-cancel')->assertRedirect();
        $this->assertEquals('mislukt', Donation::first()->status);
    }

    public function test_download_knop_geeft_een_pdf(): void
    {
        $item = Item::factory()->dier()->create(['name' => 'Jellyfish', 'price' => 10]);

        $this->post('/payment', [
            'item_id' => $item->id,
            'pet_name' => 'Gary',
            'name' => 'Gast',
            'email' => 'gast@example.com',
            'payment_method' => 'iDEAL',
        ]);

        $this->get('/payment-success')->assertSee(route('payment.pdf'), false);

        $response = $this->get('/payment-success/pdf');
        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('donocean-bon-', $response->headers->get('content-disposition'));
    }

    public function test_pdf_zonder_donatie_gaat_naar_home(): void
    {
        $this->get('/payment-success/pdf')->assertRedirect('/');
    }

    public function test_gast_donatie_komt_bij_je_account_als_je_later_inlogt(): void
    {
        $item = Item::factory()->dier()->create(['name' => 'Jellyfish', 'price' => 10]);

        // eerst als gast doneren
        $this->post('/payment', [
            'item_id' => $item->id,
            'pet_name' => 'Gary',
            'name' => 'Gast',
            'email' => 'Gast@Example.com',
            'payment_method' => 'iDEAL',
        ]);

        // later een account maken met hetzelfde e-mailadres en inloggen met de code
        $this->post('/register', ['name' => 'Gast', 'email' => 'gast@example.com']);
        $user = User::where('email', 'gast@example.com')->first();
        $code = $user->loginCodes()->first()->code;
        $this->post('/login/code', ['code' => $code]);

        $this->assertEquals($user->id, Donation::first()->user_id);
        $this->assertDatabaseHas('aquarium_items', ['user_id' => $user->id, 'item_id' => $item->id, 'pet_name' => 'Gary']);
    }

    public function test_gast_donatie_van_iemand_anders_komt_niet_bij_jou(): void
    {
        $item = Item::factory()->dier()->create();

        $this->post('/payment', [
            'item_id' => $item->id,
            'name' => 'Iemand',
            'email' => 'iemand@example.com',
            'payment_method' => 'iDEAL',
        ]);

        $user = User::factory()->create(['email' => 'ik@example.com']);
        $this->post('/login', ['email' => $user->email]);
        $this->post('/login/code', ['code' => $user->loginCodes()->first()->code]);

        $this->assertNull(Donation::first()->user_id);
        $this->assertDatabaseCount('aquarium_items', 0);
    }
}
