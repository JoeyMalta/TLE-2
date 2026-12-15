<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AquariumDemoFoodTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_demo_toggle_allows_feeding_without_spending_food(): void
    {
        $this->app->instance('env', 'local');
        config(['app.aquarium_demo_feed' => true]);
        $this->withSession(['_token' => 'demo-test-token'])->withHeader('X-CSRF-TOKEN', 'demo-test-token');
        $user = User::factory()->create(['food' => 0]);

        $this->actingAs($user)->postJson(route('aquarium.feed'))->assertUnprocessable();
        $this->postJson(route('aquarium.demo-food'), ['enabled' => true])->assertOk()->assertJson(['enabled' => true]);
        $this->postJson(route('aquarium.feed'))->assertOk()->assertJson(['food' => 0])->assertJsonStructure(['pellet']);
        $this->postJson(route('aquarium.feed'))->assertOk()->assertJson(['food' => 0]);
        $this->postJson(route('aquarium.demo-food'), ['enabled' => false])->assertOk();
        $this->postJson(route('aquarium.feed'))->assertUnprocessable();
        $this->assertSame(0, $user->fresh()->food);
    }

    public function test_demo_toggle_is_blocked_outside_local_even_with_opt_in_and_session(): void
    {
        $this->app->instance('env', 'production');
        config(['app.aquarium_demo_feed' => true]);
        $this->withSession(['_token' => 'demo-test-token'])->withHeader('X-CSRF-TOKEN', 'demo-test-token');
        $user = User::factory()->create(['food' => 0]);

        $this->actingAs($user)->withSession(['aquarium.demo_food' => true])
            ->postJson(route('aquarium.demo-food'), ['enabled' => true])->assertNotFound();
        $this->postJson(route('aquarium.feed'))->assertUnprocessable();
    }
}
