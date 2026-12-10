<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Support\InquiryNotifier;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** An answer written in the panel; the visitor can reply straight to the company mailbox. */
class InquiryReply extends Mailable
{
    public function __construct(public Inquiry $inquiry, public string $body, public ?string $answerTo = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Kristal Group] Talebinize yanıt – '.$this->inquiry->reference,
            replyTo: InquiryNotifier::validAddress($this->answerTo) ? [new Address($this->answerTo)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reply', text: 'mail.reply-text');
    }
}
