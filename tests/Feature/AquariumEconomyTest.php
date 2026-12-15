<?php

namespace Tests\Feature;

use App\Models\AquariumItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquariumEconomyTest extends TestCase
{
    use RefreshDatabase;

    private function pet(User $owner, int $feedings = 0): AquariumItem
    {
        $item = Item::factory()->create(['type' => 'dier']);

        return $owner->aquariumItems()->create([
            'item_id' => $item->id,
            'amount_fed' => $feedings,
            'in_tank' => true,
        ]);
    }

    private function feedPet(AquariumItem $pet, string $stage, int $count, ?array $reward): ?string
    {
        $pellet = $this->postJson(route('aquarium.feed'))->assertOk()->json('pellet');
        $response = $this->postJson(route('aquarium-items.feed', $pet), ['pellet' => $pellet])
            ->assertOk()->assertJson(['amount_fed' => $count, 'stage' => $stage, 'reward' => $reward]);

        return $response->json('reward.id');
    }

    public function test_growth_sets_reward_value_and_cadence(): void
    {
        $owner = User::factory()->create(['food' => 8, 'coins' => 24]);
        $this->actingAs($owner);
        $pet = $this->pet($owner, 3);

        $coin = $this->feedPet($pet, 'guppy', 4, ['type' => 'shell', 'value' => 1]);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $coin])->assertOk()->assertJson(['coins' => 25]);

        $diamond = $this->feedPet($pet, 'adult', 5, ['type' => 'seaglass', 'value' => 10]);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $diamond])->assertOk()->assertJson(['coins' => 35]);
        $this->feedPet($pet, 'adult', 6, null);

        $pet->update(['amount_fed' => 14]);
        $shakti = $this->feedPet($pet, 'elder', 15, ['type' => 'pearl', 'value' => 50]);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $shakti])->assertOk()->assertJson(['coins' => 85]);
        $this->feedPet($pet, 'elder', 16, null);
    }

    public function test_pellets_and_drops_are_single_use_owned_and_expire(): void
    {
        $owner = User::factory()->create(['food' => 2]);
        $stranger = User::factory()->create();
        $pet = $this->pet($owner);

        $this->actingAs($owner);
        $pellet = $this->postJson(route('aquarium.feed'))->assertOk()->json('pellet');
        $this->assertSame(0, (int) $owner->fresh()->coins);
        $reward = $this->postJson(route('aquarium-items.feed', $pet), ['pellet' => $pellet])
            ->assertOk()->json('reward.id');
        $this->postJson(route('aquarium-items.feed', $pet), ['pellet' => $pellet])->assertUnprocessable();
        $this->actingAs($stranger)->postJson(route('aquarium.coin'), ['reward_id' => $reward])->assertNotFound();

        $this->actingAs($owner)->postJson(route('aquarium.coin'), ['reward_id' => $reward])
            ->assertOk()->assertJson(['coins' => 1]);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $reward])->assertNotFound();

        $reward = $this->feedPet($pet, 'guppy', 2, ['value' => 1]);
        $this->travel(16)->seconds();
        $this->postJson(route('aquarium.coin'), ['reward_id' => $reward])->assertNotFound();
        $this->postJson(route('aquarium.helpers.status'))->assertOk()->assertJson(['coins' => 1, 'collected' => 0]);
        $this->assertDatabaseMissing('aquarium_rewards', ['id' => $reward]);
    }

    public function test_egg_charges_wallet_and_unlocks_known_helpers_in_order(): void
    {
        $user = User::factory()->create(['coins' => 1100]);
        $url = route('aquarium.hatch');

        $this->actingAs($user)->postJson($url, ['helper' => 'snail', 'invested' => 0])->assertUnprocessable();
        $this->assertSame(1100, (int) $user->fresh()->coins);
        $this->postJson($url, ['helper' => 'seahorse', 'invested' => 0])
            ->assertOk()->assertJson(['coins' => 1000, 'invested' => 100, 'next_helper' => 'seahorse', 'hatched' => null]);
        $this->postJson($url, ['helper' => 'seahorse', 'invested' => 0])->assertUnprocessable();
        $this->assertSame(100, (int) $user->fresh()->aquarium_egg_coins);

        foreach ([100, 200, 300, 400] as $invested) {
            $result = $this->postJson($url, ['helper' => 'seahorse', 'invested' => $invested])->assertOk();
        }
        $result->assertJson(['coins' => 600, 'invested' => 0, 'next_helper' => 'snail', 'hatched' => 'seahorse']);
        $this->postJson($url, ['helper' => 'seahorse', 'invested' => 0])->assertUnprocessable();
        foreach ([0, 100, 200, 300, 400] as $invested) {
            $result = $this->postJson($url, ['helper' => 'snail', 'invested' => $invested])->assertOk();
        }
        $result->assertJson(['coins' => 100, 'invested' => 0, 'next_helper' => null, 'hatched' => 'snail']);
        $this->assertSame(['seahorse', 'snail'], $user->fresh()->aquarium_helpers);
        $this->assertSame(100, (int) $user->fresh()->coins);
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_wallet_is_shared_by_the_egg_and_decorations_and_slots_are_owned(): void
    {
        $user = User::factory()->create(['coins' => 500]);
        $stranger = User::factory()->create();

        $this->actingAs($user)->from(route('dashboard'))->post(route('aquarium.decorations.buy', 'coral'))->assertRedirect();
        $this->assertSame(465, (int) $user->fresh()->coins);
        $this->postJson(route('aquarium.hatch'), ['helper' => 'seahorse', 'invested' => 400])->assertUnprocessable();
        $this->post(route('aquarium.decorations.buy', 'coral'))->assertSessionHasErrors('decoration');
        $this->post(route('aquarium.decorations.place', 'coral'), ['slot' => 1])->assertRedirect();
        $this->post(route('aquarium.decorations.buy', 'shell'))->assertRedirect();
        $this->post(route('aquarium.decorations.place', 'shell'), ['slot' => 1])->assertRedirect();
        $this->assertDatabaseHas('aquarium_decorations', ['user_id' => $user->id, 'decoration' => 'coral', 'slot' => null]);
        $this->assertDatabaseHas('aquarium_decorations', ['user_id' => $user->id, 'decoration' => 'shell', 'slot' => 1]);
        $this->assertSame(400, (int) $user->fresh()->coins);

        $this->actingAs($stranger)->post(route('aquarium.decorations.place', 'shell'), ['slot' => 2])->assertNotFound();
        $this->actingAs($user)->post(route('aquarium.decorations.place', 'shell'), ['slot' => null])->assertRedirect();
        $this->assertDatabaseHas('aquarium_decorations', ['user_id' => $user->id, 'decoration' => 'shell', 'slot' => null]);
    }

    public function test_helpers_award_once_and_snail_collects_only_its_owners_missed_rewards(): void
    {
        $owner = User::factory()->create(['coins' => 1000, 'food' => 2]);
        $other = User::factory()->create(['food' => 1]);
        $this->actingAs($owner);
        foreach (['seahorse', 'snail'] as $helper) {
            foreach ([0, 100, 200, 300, 400] as $invested) {
                $this->postJson(route('aquarium.hatch'), ['helper' => $helper, 'invested' => $invested])->assertOk();
            }
        }
        $reward = $this->feedPet($this->pet($owner, 4), 'adult', 5, ['value' => 10]);
        $this->actingAs($other);
        $otherReward = $this->feedPet($this->pet($other), 'guppy', 1, ['value' => 1]);

        $this->travel(61)->seconds();
        $this->actingAs($owner)->postJson(route('aquarium.helpers.status'))->assertOk()->assertJson([
            'coins' => 10, 'food' => 2, 'food_added' => 1, 'collected' => 10,
        ]);
        $this->postJson(route('aquarium.helpers.status'))->assertOk()->assertJson([
            'coins' => 10, 'food' => 2, 'food_added' => 0, 'collected' => 0,
        ]);
        $this->assertDatabaseMissing('aquarium_rewards', ['id' => $reward]);
        $this->assertDatabaseHas('aquarium_rewards', ['id' => $otherReward]);
        $this->assertSame(0, (int) $other->fresh()->coins);
    }

    public function test_below_one_hundred_coins_cannot_buy_the_first_piece(): void
    {
        $user = User::factory()->create(['coins' => 99]);
        $this->actingAs($user)->postJson(route('aquarium.hatch'), [
            'helper' => 'seahorse', 'invested' => 0,
        ])->assertUnprocessable();
        $this->assertSame(99, (int) $user->fresh()->coins);
        $this->assertSame(0, (int) $user->fresh()->aquarium_egg_coins);
    }

    public function test_all_six_tank_animals_have_distinct_growth_artwork(): void
    {
        foreach (['fishy', 'golden-fishy', 'jellyfish', 'stingray', 'hammerhead', 'whaleshark'] as $name) {
            $paths = \App\Models\AquariumItem::artworkFor('images/'.$name.'.png');
            $this->assertCount(3, array_unique($paths));
            foreach ($paths as $image) {
                $this->assertFileExists(public_path($image));
            }
        }

        $this->assertSame('guppy', \App\Models\AquariumItem::stageFor(4));
        $this->assertSame('adult', \App\Models\AquariumItem::stageFor(5));
        $this->assertSame('elder', \App\Models\AquariumItem::stageFor(15));
    }

    public function test_litter_floats_by_now_and_then_and_cleaning_it_up_pays_reef_points(): void
    {
        $owner = User::factory()->create(['coins' => 0]);
        $this->actingAs($owner);
        $this->pet($owner);

        $litter = $this->postJson(route('aquarium.litter'))->assertOk()->json('litter');
        $this->assertContains($litter['type'], ['bottle', 'can', 'bag']);
        $this->assertSame(\App\Http\Controllers\AquariumController::LITTER_VALUE, $litter['value']);

        // meteen nog een keer vragen levert niets op: er zit een wachttijd op
        $this->postJson(route('aquarium.litter'))->assertOk()->assertJson(['litter' => null]);

        $this->postJson(route('aquarium.coin'), ['reward_id' => $litter['id']])
            ->assertOk()->assertJson(['coins' => \App\Http\Controllers\AquariumController::LITTER_VALUE]);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $litter['id']])->assertNotFound();
    }

    public function test_litter_has_a_daily_limit_and_needs_animals(): void
    {
        $empty = User::factory()->create();
        $this->actingAs($empty)->postJson(route('aquarium.litter'))->assertNotFound();

        $owner = User::factory()->create();
        $this->actingAs($owner);
        $this->pet($owner);
        \Illuminate\Support\Facades\Cache::put(
            "aquarium-litter-count:{$owner->id}:".today()->toDateString(),
            \App\Http\Controllers\AquariumController::LITTER_PER_DAY,
            now()->endOfDay(),
        );
        $this->postJson(route('aquarium.litter'))->assertOk()->assertJson(['litter' => null]);
    }

    public function test_seahorse_still_brings_a_pellet_in_the_local_demo_with_unlimited_food(): void
    {
        $this->app['env'] = 'local';
        config(['app.aquarium_demo_feed' => true]);
        // buiten 'testing' slaat Laravel de csrf-check niet meer over
        $this->withoutMiddleware(array_filter([
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            'Illuminate\\Foundation\\Http\\Middleware\\PreventRequestForgery',
        ], 'class_exists'));
        $user = User::factory()->create(['food' => 20, 'aquarium_helpers' => ['seahorse']]);

        $this->actingAs($user)->withSession(['aquarium.demo_food' => true])
            ->postJson(route('aquarium.helpers.status'))->assertOk()->assertJson(['food' => 20, 'food_added' => 1]);
        $this->postJson(route('aquarium.helpers.status'))->assertOk()->assertJson(['food_added' => 0]);
    }
}
