<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Een vraag van het contactformulier, voor de helpdesk.
// Reply-to is de supporter: op "beantwoorden" drukken en je mailt de supporter terug.
class HelpdeskQuestionMail extends Mailable
{
    public function __construct(
        public string $topic,
        public string $name,
        public string $email,
        public string $question,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Helpdesk: ' . $this->topic,
            replyTo: [new Address($this->email, $this->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.helpdesk-question');
    }
}
