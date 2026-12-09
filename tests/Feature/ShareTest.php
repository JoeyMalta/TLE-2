<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareTest extends TestCase
{
    use RefreshDatabase;

    public function test_na_een_donatie_kan_je_delen_op_instagram_en_x(): void
    {
        $item = Item::factory()->create(['type' => 'dier', 'name' => 'Jellyfish', 'price' => 10]);

        $this->post('/payment', [
            'item_id' => $item->id,
            'pet_name' => 'Gary',
            'name' => 'Jan',
            'email' => 'jan@example.com',
            'payment_method' => 'iDEAL',
        ]);

        $this->get('/payment-success')->assertOk()
            ->assertSee('Spread the word')
            ->assertSee('Instagram')
            // de tekst voor X staat al klaar, met het diertje en zijn naam
            ->assertSee('https://x.com/intent/tweet?text=' . rawurlencode('I just adopted a Jellyfish named Gary'), false);
    }

    public function test_deeltekst_noemt_geen_bedrag(): void
    {
        $this->post('/payment', ['amount' => 25, 'name' => 'Jan', 'email' => 'jan@example.com', 'payment_method' => 'iDEAL']);

        // de hele tekst voor X, er staat geen bedrag in
        $tekst = rawurlencode('I just donated on Donocean to help clean the ocean! Join me');

        $this->get('/payment-success')->assertOk()
            ->assertSee('https://x.com/intent/tweet?text=' . $tekst . '&amp;url=', false);
    }

    public function test_je_kan_je_aquarium_delen(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['type' => 'dier']);
        $user->aquariumItems()->create(['item_id' => $item->id]);

        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertSee('Post on X')
            ->assertSee(rawurlencode('My aquarium on Donocean has 1 sea animal,'), false);
    }

    public function test_leeg_aquarium_heeft_geen_deelknoppen(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertDontSee('Post on X');
    }
}
