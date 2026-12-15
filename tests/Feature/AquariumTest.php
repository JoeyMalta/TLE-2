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

    public function test_gast_kan_niet_voeren_of_munten_verzamelen(): void
    {
        $this->postJson('/aquarium/daily-food')->assertUnauthorized();
        $this->postJson('/aquarium/feed')->assertUnauthorized();
        $this->postJson('/aquarium/coin')->assertUnauthorized();
        $this->post('/aquarium/hatch')->assertRedirect(route('login'));
    }

    public function test_speciaal_diertje_is_niet_te_koop(): void
    {
        $goud = Item::factory()->create(['type' => 'dier', 'name' => 'Golden Fishy', 'is_limited' => true]);

        $this->get('/shop')->assertOk()->assertDontSee('Golden Fishy');
        $this->get('/adopt/' . $goud->id)->assertNotFound();
        $this->post('/payment', ['item_id' => $goud->id, 'name' => 'Jan', 'email' => 'jan@example.com', 'payment_method' => 'iDEAL'])
            ->assertSessionHasErrors('item_id');
    }

    public function test_old_egg_parameter_never_turns_a_donation_into_an_egg_purchase(): void
    {
        $user = User::factory()->create(['coins' => 500]);
        Item::factory()->create(['type' => 'dier', 'is_limited' => true]);

        $this->actingAs($user)->get('/payment?egg=1')
            ->assertOk()->assertDontSee('Your egg is ready');
        $this->post('/payment', ['amount' => 10, 'payment_method' => 'iDEAL', 'egg' => 1])
            ->assertRedirect(route('payment.success'));

        $this->assertSame(500, $user->fresh()->coins);
        $this->assertSame([], $user->fresh()->aquarium_helpers ?? []);
        $this->assertDatabaseCount('donations', 1);
        $this->assertDatabaseCount('aquarium_items', 0);
    }

    public function test_aquarium_shows_the_next_helper_and_link_to_coin_decorations(): void
    {
        $user = User::factory()->create(['coins' => 120]);
        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()->assertSee('Buy egg piece for 100 Reef Points')->assertSee('data-aquarium-toolbar', false)
            ->assertSee(route('aquarium.workshop').'#aquarium-helpers', false)
            ->assertDontSee('Aquarium workshop')
            ->assertDontSee('Hatch it with a donation');
        $this->get(route('aquarium.workshop'))->assertOk()
            ->assertSee('Mystery helper 1')->assertSee('Mystery helper 2')->assertDontSee('Seahorse')->assertDontSee('Snail')
            ->assertSee(route('shop').'#tank-decor', false);
        $this->get(route('shop'))->assertOk()
            ->assertSee('Tank decorations')->assertSee('Buy for 35 Reef Points');
    }
}
