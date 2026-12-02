<?php

namespace Tests\Feature;

use App\Models\Donation;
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

        $this->get('/')->assertOk()->assertSee('€1.500/')->assertSee('How it works');
    }

    public function test_footer_staat_op_de_homepage(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('aria-label="Footer"', false)
            ->assertSee('Adopt an animal')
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
        $this->get('/')->assertSee('Home')->assertSee('Adopt')->assertSee('Log in')->assertDontSee('Open menu');
    }
}
