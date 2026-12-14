<?php

namespace App\Http\Controllers;

use App\Mail\HelpdeskQuestionMail;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

// Contact met de helpdesk (#33), net als bij The Ocean Cleanup: eerst de FAQ, dan pas mailen.
// Je vraag gaat per mail naar de helpdesk (HELPDESK_EMAIL in de .env) en de helpdesk antwoordt gewoon per mail.
// Lokaal staat MAIL_MAILER op log, dan staat de mail in storage/logs/laravel.log.
class ContactController extends Controller
{
    // De onderwerpen in het formulier. Zo weet de helpdesk meteen waar de vraag over gaat.
    const TOPICS = ['My donation', 'My receipt', 'Logging in or my account', 'My aquarium or egg', 'Something else'];

    public function create()
    {
        return view('contact', ['topics' => self::TOPICS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'topic' => ['required', Rule::in(self::TOPICS)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'question' => ['required', 'string', 'max:2000'],
        ]);

        Mail::to(config('mail.helpdesk'))->send(new HelpdeskQuestionMail(
            $data['topic'],
            $data['name'],
            $data['email'],
            $data['question'],
        ));

        // Ingelogd? Dan schrijven we het op, zo kan de beheerder tellen hoeveel vragen er binnenkomen.
        if ($request->user()) {
            ActionLog::schrijf($request->user(), 'vraag');
        }

        return redirect()->route('contact')->with('sent', $data['email']);
    }
}
