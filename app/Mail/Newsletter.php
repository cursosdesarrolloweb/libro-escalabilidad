<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Newsletter extends Mailable
{
    use Queueable, SerializesModels;

    public int $tries = 4;

    public function __construct()
    {
        $this->onQueue('low');
    }

    /** @return list<int> */
    public function backoff(): array
    {
        return [
            random_int(60, 120),
            random_int(60, 120),
            random_int(60, 120),
        ];
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Los eventos de este mes');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.newsletter');
    }
}
