<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_laat_het_echte_opgehaalde_bedrag_zien(): void
    {
        Donation::factory()->create(['amount' => 1200, 'status' => 'betaald']);
        Donation::factory()->create(['amount' => 300, 'status' => 'betaald']);
        Donation::factory()->create(['amount' => 999, 'status' => 'mislukt']);

        $this->get('/')->assertOk()->assertSee('1.500 plastic bottles cleaned up')->assertSee('How it works');
    }

    public function test_homepage_vertelt_wie_we_helpen_en_dat_het_cijfer_een_voorbeeld_is(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Who you help')
            ->assertSee('cleans up the world')
            ->assertSee('(example figure)');
    }

    public function test_footer_staat_op_de_homepage(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('aria-label="Footer"', false)
            ->assertSee('Donate now');
    }

    public function test_eigen_404_pagina(): void
    {
        $this->get('/bestaat-niet')->assertNotFound()->assertSee('This page swam away');
        $this->get('/adopt/999')->assertNotFound();
    }

    public function test_donate_knop_op_homepage_gaat_naar_de_store(): void
    {
        $this->get('/')->assertOk()->assertSee('href="' . route('shop') . '"', false);
    }

    public function test_navbar_links_staan_altijd_in_beeld(): void
    {
        $this->get('/')->assertSee('Home')->assertSee('Log in')->assertDontSee('Open menu');
    }

    public function test_logo_staat_in_de_navbar(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('aria-label="Donocean home"', false)
            ->assertSee('favicon.svg');
    }

    public function test_adopt_gaat_alleen_via_de_store(): void
    {
        // je kiest eerst een diertje in de store, dus geen losse adopt link in navbar of footer
        $this->get('/')->assertDontSee('href="' . route('adopt') . '"', false);
    }

    public function test_slider_begint_bij_het_opgehaalde_deel_van_het_doel(): void
    {
        // 250.000 van 1.000.000 is 25% schoon, dus de lijn staat op 75%
        Donation::factory()->create(['amount' => 250000, 'status' => 'betaald']);

        $this->get('/')->assertOk()
            ->assertSee('data-start="75"', false)
            ->assertSee('data-goal="1000000"', false)
            ->assertSee('goal 1.000.000');
    }

    public function test_bedrag_van_de_slider_staat_al_ingevuld_op_de_betaalpagina(): void
    {
        $this->get('/payment?amount=25')->assertOk()->assertSee('amount: 25', false);
    }

    public function test_te_hoog_bedrag_via_de_link_mag_niet(): void
    {
        $this->get('/payment?amount=50000')->assertSessionHasErrors('amount');
    }

    public function test_bedankje_een_keer_direct_na_je_donatie_met_je_eigen_naam(): void
    {
        $user = User::factory()->create(['name' => 'Dave']);

        $this->actingAs($user)->post('/payment', ['amount' => 5, 'payment_method' => 'iDEAL'])
            ->assertRedirect('/payment-success');
        $this->get('/payment-success')->assertOk();

        $this->get('/')->assertOk()->assertSee('Thank you for your donation Dave!');
        // daarna is het bedankje weg
        $this->get('/')->assertOk()->assertDontSee('Thank you for your donation');
    }

    public function test_geen_bedankje_voor_een_oude_donatie(): void
    {
        // oude donatie met een andere naam erop, bijvoorbeeld als gast gedaan en later gekoppeld
        $user = User::factory()->create(['name' => 'Dave']);
        Donation::factory()->create(['user_id' => $user->id, 'name' => 'Iemand Anders', 'status' => 'betaald']);

        $this->actingAs($user)->get('/')->assertOk()
            ->assertDontSee('Thank you for your donation')
            ->assertDontSee('Iemand Anders');
    }

    public function test_gast_krijgt_geen_bedankje_op_de_homepage(): void
    {
        $this->post('/payment', ['amount' => 5, 'name' => 'Gast', 'email' => 'gast@example.com', 'payment_method' => 'iDEAL']);
        $this->get('/payment-success')->assertOk();

        $this->get('/')->assertOk()->assertDontSee('Thank you for your donation');
    }

    public function test_geen_bedankje_voor_de_donatie_van_iemand_anders(): void
    {
        // als gast gedoneerd met een ander e-mailadres, daarna met een ander account op dezelfde computer
        $this->post('/payment', ['amount' => 5, 'name' => 'Gast', 'email' => 'gast@example.com', 'payment_method' => 'iDEAL']);

        $this->actingAs(User::factory()->create())->get('/')->assertOk()
            ->assertDontSee('Thank you for your donation');
    }

    public function test_ingelogde_supporter_ziet_eigen_impact_in_flessen(): void
    {
        $user = User::factory()->create();
        Donation::factory()->create(['user_id' => $user->id, 'amount' => 20, 'status' => 'betaald']);
        Donation::factory()->create(['user_id' => $user->id, 'amount' => 10, 'status' => 'betaald']);
        Donation::factory()->create(['user_id' => $user->id, 'amount' => 99, 'status' => 'mislukt']);

        $this->actingAs($user)->get('/')->assertOk()
            ->assertSee('Your impact')
            ->assertSee('You helped clean up ≈ 30 plastic bottles');

        $this->actingAs($user)->get(route('donations.index'))->assertOk()
            ->assertSee('You helped clean up ≈ 30 plastic bottles');
    }

    public function test_gast_ziet_geen_persoonlijke_impact(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Your impact');
    }
}
