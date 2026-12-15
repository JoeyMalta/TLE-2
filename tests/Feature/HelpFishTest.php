<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpFishTest extends TestCase
{
    use RefreshDatabase;

    public function test_help_fish_is_available_on_the_home_and_login_pages(): void
    {
        $this->withoutVite();

        foreach (['home', 'login'] as $name) {
            $this->get(route($name))
                ->assertOk()
                ->assertSee('data-help-fish', false)
                ->assertSee(route('faq').'#account', false)
                ->assertSee(route('faq').'#receipts', false)
                ->assertSee(route('contact'), false)
                ->assertSee('images/jellyfish.png', false)
                ->assertSee('data-help-form', false)
                ->assertSee('Gary help chat');
        }
    }

    public function test_the_three_help_topics_point_to_existing_destinations(): void
    {
        $this->withoutVite();

        $this->get(route('faq'))
            ->assertOk()
            ->assertSee('id="account"', false)
            ->assertSee('id="receipts"', false);

        $this->get(route('contact'))
            ->assertOk();
    }
}
