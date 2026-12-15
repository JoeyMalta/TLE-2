<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_use_public_images_on_index_and_details(): void
    {
        $this->get(route('projects'))->assertOk()
            ->assertSee(asset('images/projects/1.png'), false)
            ->assertSee(asset('images/projects/2.jpg'), false);

        $this->get(route('projects.show', 0))->assertOk()
            ->assertSee('SEA for the sea')
            ->assertSee(asset('images/projects/1.png'), false);

        $this->get(route('projects.show', 99))->assertNotFound();
    }

    public function test_projectkaartjes_laten_de_cause_en_hoe_je_helpt_zien(): void
    {
        $this->get(route('projects'))->assertOk()
            ->assertSee('The cause')
            ->assertSee('How you help')
            ->assertSee('Help this cause')
            ->assertSee('href="' . route('shop') . '"', false);
    }
}
