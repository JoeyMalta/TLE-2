<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquariumDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_open_rename_and_feed_a_pet_without_breaking_the_aquarium(): void
    {
        $owner = User::factory()->create(['food' => 1]);
        $item = Item::factory()->create(['type' => 'dier']);
        $pet = $owner->aquariumItems()->create(['item_id' => $item->id, 'in_tank' => true]);

        $this->actingAs($owner)->get(route('dashboard'))
            ->assertOk()->assertSee(route('aquarium.show', $pet), false)
            ->assertSee('>Unnamed</h2>', false)
            ->assertSee('data-pet-card-species>(' . e($item->name) . ')</p>', false);
        $this->get(route('aquarium.show', $pet))->assertOk()->assertSee($item->name);
        $this->put(route('aquarium.update', $pet), ['pet_name' => 'Bubbles'])
            ->assertRedirect(route('aquarium.show', $pet));
        $pellet = $this->postJson(route('aquarium.feed'))->assertOk()->assertJson(['food' => 0])->json('pellet');
        $reward = $this->postJson(route('aquarium-items.feed', $pet), ['pellet' => $pellet])
            ->assertOk()->assertJson(['amount_fed' => 1])->json('reward.id');
        $this->postJson(route('aquarium-items.feed', $pet), ['pellet' => $pellet])->assertUnprocessable();
        $this->assertSame(1, $pet->fresh()->amount_fed);
        $this->get(route('dashboard'))->assertOk()->assertSee('amountFed: 1', false);
        $this->postJson(route('aquarium.coin'), ['reward_id' => $reward])->assertOk()->assertJson(['coins' => 1]);
        $this->get(route('aquarium.show', $pet))->assertOk()->assertSee('Bubbles');
    }

    public function test_other_users_cannot_view_rename_or_feed_the_pet(): void
    {
        $owner = User::factory()->create();
        $pet = $owner->aquariumItems()->create([
            'item_id' => Item::factory()->create(['type' => 'dier'])->id,
            'pet_name' => 'Bubbles',
            'in_tank' => true,
        ]);

        $this->actingAs(User::factory()->create());
        $this->get(route('aquarium.show', $pet))->assertForbidden();
        $this->put(route('aquarium.update', $pet), ['pet_name' => 'Changed'])->assertForbidden();
        $this->postJson(route('aquarium-items.feed', $pet))->assertNotFound();
        $this->assertSame('Bubbles', $pet->fresh()->pet_name);
        $this->assertSame(0, $pet->fresh()->amount_fed);
    }
}
