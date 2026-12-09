<?php

namespace Tests\Feature;

use App\Models\ActionLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class HelpdeskBasisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // twee testroutes om de rol-middleware te controleren
        Route::middleware(['web', 'auth', 'rol:support,beheerder'])->get('/test-support', fn () => 'ok');
        Route::middleware(['web', 'auth', 'rol:beheerder'])->get('/test-beheer', fn () => 'ok');
    }

    public function test_supporter_mag_niet_bij_support_of_beheer(): void
    {
        $supporter = User::factory()->create();

        $this->actingAs($supporter)->get('/test-support')->assertForbidden();
        $this->actingAs($supporter)->get('/test-beheer')->assertForbidden();
    }

    public function test_support_mag_bij_support_maar_niet_bij_beheer(): void
    {
        $support = User::factory()->support()->create();

        $this->actingAs($support)->get('/test-support')->assertOk();
        $this->actingAs($support)->get('/test-beheer')->assertForbidden();
    }

    public function test_beheerder_mag_overal_bij(): void
    {
        $beheerder = User::factory()->beheerder()->create();

        $this->actingAs($beheerder)->get('/test-support')->assertOk();
        $this->actingAs($beheerder)->get('/test-beheer')->assertOk();
    }

    public function test_gast_wordt_naar_inloggen_gestuurd(): void
    {
        $this->get('/test-support')->assertRedirect(route('login'));
    }

    public function test_schakelaar_heeft_standaardstand_en_kan_om(): void
    {
        $this->assertTrue(Setting::aan('opzeggen'));
        $this->assertFalse(Setting::aan('aquarium_spel'));

        Setting::zet('opzeggen', false);

        $this->assertFalse(Setting::aan('opzeggen'));
    }

    public function test_log_ziet_of_support_het_namens_supporter_deed(): void
    {
        $supporter = User::factory()->create();
        $support = User::factory()->support()->create();

        $this->actingAs($supporter);
        $zelf = ActionLog::schrijf($supporter, 'pauze');

        $this->actingAs($support);
        $namens = ActionLog::schrijf($supporter, 'pauze');

        $this->assertFalse($zelf->namens());
        $this->assertTrue($namens->namens());
    }

    public function test_seeder_maakt_sanne_en_support_aan(): void
    {
        $this->seed();

        $sanne = User::where('email', 'sanne@example.com')->first();

        $this->assertNotNull($sanne);
        $this->assertFalse($sanne->heeftAdres());

        $sanne->update(['street' => 'Wijnhaven 107', 'postal_code' => '3011 WN', 'city' => 'Rotterdam']);
        $this->assertTrue($sanne->fresh()->heeftAdres());
        $this->assertSame('actief', $sanne->recurringDonations()->first()->status);
        $this->assertSame(12, $sanne->donations()->whereYear('created_at', 2025)->count());
        $this->assertTrue(User::where('email', 'support@example.com')->first()->isSupport());
    }
}
