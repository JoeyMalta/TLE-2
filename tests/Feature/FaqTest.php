<?php

namespace Tests\Feature;

use App\Mail\HelpdeskQuestionMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    private function vraag(array $anders = []): array
    {
        return array_merge([
            'topic' => 'My receipt',
            'name' => 'Sanne de Vries',
            'email' => 'sanne@example.com',
            'question' => 'Where can I find my receipt?',
        ], $anders);
    }

    public function test_faq_werkt_zonder_inloggen(): void
    {
        $this->get('/faq')->assertOk()
            ->assertSee('How do I log in?')
            ->assertSee('Is it a game of luck?')
            ->assertSee(config('mail.helpdesk'));
    }

    public function test_faq_staat_in_het_menu(): void
    {
        $this->get('/')->assertSee(route('faq'));
    }

    public function test_contactpagina_werkt_zonder_inloggen(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Ask our helpdesk');
    }

    public function test_vraag_gaat_per_mail_naar_de_helpdesk(): void
    {
        Mail::fake();

        $this->post('/contact', $this->vraag())
            ->assertRedirect(route('contact'))
            ->assertSessionHas('sent', 'sanne@example.com');

        // de helpdesk kan gewoon op beantwoorden drukken
        Mail::assertSent(HelpdeskQuestionMail::class, function ($mail) {
            return $mail->hasTo(config('mail.helpdesk')) && $mail->hasReplyTo('sanne@example.com');
        });
    }

    public function test_vraag_moet_compleet_zijn(): void
    {
        Mail::fake();

        $this->post('/contact', ['topic' => 'Hacking', 'email' => 'geen-email'])
            ->assertSessionHasErrors(['topic', 'name', 'email', 'question']);

        Mail::assertNothingSent();
    }

    public function test_vraag_van_ingelogde_supporter_staat_in_het_log(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/contact')->assertSee($user->email);
        $this->actingAs($user)->post('/contact', $this->vraag(['email' => $user->email]));

        $this->assertDatabaseHas('action_logs', ['user_id' => $user->id, 'done_by' => $user->id, 'action' => 'vraag']);
    }

    public function test_faq_tab_title_escapes_ampersand_once(): void
    {
        $this->get(route('faq'))->assertOk()
            ->assertSee('<title>Help &amp; FAQ - Donocean</title>', false);
    }
}
