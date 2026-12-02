<?php

namespace Tests\Feature;

use Tests\TestCase;

class ButtonTest extends TestCase
{
    public function test_button_is_standaard_type_button(): void
    {
        $this->blade('<x-primary-button>Sluiten</x-primary-button>')
            ->assertSee('type="button"', false)
            ->assertSee('Sluiten');

        $this->blade('<x-secondary-button>Sluiten</x-secondary-button>')
            ->assertSee('type="button"', false);
    }

    public function test_type_submit_wordt_doorgegeven(): void
    {
        $this->blade('<x-primary-button type="submit">Doneer</x-primary-button>')
            ->assertSee('type="submit"', false)
            ->assertDontSee('type="button"', false);

        $this->blade('<x-secondary-button type="submit">Doneer</x-secondary-button>')
            ->assertSee('type="submit"', false)
            ->assertDontSee('type="button"', false);
    }

    public function test_extra_classes_en_breedte_werken(): void
    {
        $this->blade('<x-primary-button width="w-full" class="mt-4">Doneer</x-primary-button>')
            ->assertSee('w-full', false)
            ->assertSee('mt-4', false)
            ->assertSee('bg-[#01CBE1]', false);
    }
}
