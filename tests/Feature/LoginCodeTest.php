<?php

namespace Tests\Feature;

use App\Mail\LoginCodeMail;
use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

// Inloggen en registreren met e-mail + code.
class LoginCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_inlogpagina_werkt(): void
    {
        $this->get('/login')->assertOk()->assertSee('Send me a code');
    }

    public function test_je_krijgt_een_code_van_6_cijfers_per_mail(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email])->assertRedirect('/login/code');

        $code = $user->loginCodes()->first();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code->code);
        $this->assertTrue($code->expires_at->between(now()->addMinutes(9), now()->addMinutes(10)));
        Mail::assertSent(LoginCodeMail::class, fn ($mail) => $mail->hasTo($user->email) && $mail->code === $code->code);
    }

    public function test_onbekend_emailadres_geeft_een_fout(): void
    {
        $this->post('/login', ['email' => 'bestaatniet@example.com'])->assertSessionHasErrors('email');
    }

    public function test_inloggen_met_de_goede_code(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email]);
        $code = $user->loginCodes()->first()->code;

        $this->post('/login/code', ['code' => $code])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->loginCodes()->first()->used_at);
    }

    public function test_verkeerde_code_logt_niet_in(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email]);
        $code = $user->loginCodes()->first()->code;
        $fout = $code === '111111' ? '222222' : '111111';

        $this->post('/login/code', ['code' => $fout])->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_code_werkt_maar_een_keer(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email]);
        $code = $user->loginCodes()->first()->code;
        $this->post('/login/code', ['code' => $code]);
        $this->post('/logout');

        // opnieuw dezelfde code proberen
        $this->withSession(['login_email' => $user->email])
            ->post('/login/code', ['code' => $code])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_verlopen_code_werkt_niet(): void
    {
        $user = User::factory()->create();
        LoginCode::create(['user_id' => $user->id, 'code' => '123456', 'expires_at' => now()->subMinute()]);

        $this->withSession(['login_email' => $user->email])
            ->post('/login/code', ['code' => '123456'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_na_5_foute_pogingen_ben_je_geblokkeerd(): void
    {
        $user = User::factory()->create();
        LoginCode::create(['user_id' => $user->id, 'code' => '123456', 'expires_at' => now()->addMinutes(10)]);

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['login_email' => $user->email])->post('/login/code', ['code' => '000000']);
        }

        // nu ook met de goede code niet meer
        $this->withSession(['login_email' => $user->email])
            ->post('/login/code', ['code' => '123456'])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_registreren_met_code(): void
    {
        $this->post('/register', ['name' => 'Gary', 'email' => 'gary@example.com'])->assertRedirect('/login/code');

        $user = User::where('email', 'gary@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->password);

        $this->post('/login/code', ['code' => $user->loginCodes()->first()->code]);

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_registreren_met_hoofdletters_in_email_werkt(): void
    {
        $this->post('/register', ['name' => 'Sam', 'email' => ' Sam@Example.com '])->assertRedirect('/login/code');

        $this->assertNotNull(User::where('email', 'sam@example.com')->first());
    }

    public function test_registreren_met_bestaand_emailadres_mag_niet(): void
    {
        $user = User::factory()->create();

        $this->post('/register', ['name' => 'Iemand', 'email' => $user->email])->assertSessionHasErrors('email');
    }

    public function test_nieuwe_code_maakt_de_oude_ongeldig(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email]);
        $oud = $user->loginCodes()->first()->code;

        $this->post('/login/code/resend');
        $nieuw = $user->loginCodes()->latest('id')->first()->code;

        if ($oud !== $nieuw) {
            $this->post('/login/code', ['code' => $oud])->assertSessionHasErrors('code');
            $this->assertGuest();
        }

        $this->post('/login/code', ['code' => $nieuw]);
        $this->assertAuthenticatedAs($user);
    }

    public function test_geblokkeerde_gebruiker_kan_niet_inloggen(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_blocked' => true])->save();

        $this->post('/login', ['email' => $user->email])->assertSessionHasErrors('email');
    }

    public function test_uitloggen(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_inloggen_vanaf_de_betaalpagina_brengt_je_terug(): void
    {
        $user = User::factory()->create();

        $this->get('/payment?item=1&pet_name=Gary');
        $this->get('/login', ['referer' => url('/payment?item=1&pet_name=Gary')]);
        $this->post('/login', ['email' => $user->email]);
        $code = $user->loginCodes()->first()->code;

        $this->post('/login/code', ['code' => $code])->assertRedirect('/payment?item=1&pet_name=Gary');
    }

    public function test_registreren_met_email_al_ingevuld(): void
    {
        $this->get('/register?email=gast@example.com')->assertSee('value="gast@example.com"', false);
    }
}
