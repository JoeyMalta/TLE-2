<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// De mail met de inlogcode. Lokaal staat MAIL_MAILER op log,
// dan komt de mail in storage/logs/laravel.log terecht.
class LoginCodeMail extends Mailable
{
    public function __construct(public string $code)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Donocean login code');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.login-code');
    }
}
