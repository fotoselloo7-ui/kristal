<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent from the SMTP screen; shows the signature exactly as real messages carry it. */
class SmtpTest extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kristal Group SMTP testi');
    }

    public function content(): Content
    {
        return new Content(view: 'mail.test', text: 'mail.test-text');
    }
}
