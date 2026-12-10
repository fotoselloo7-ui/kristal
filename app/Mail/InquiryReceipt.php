<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Transactional confirmation only; it carries no promotional content. */
class InquiryReceipt extends Mailable
{
    public function __construct(public Inquiry $inquiry, public array $identity) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[Kristal Group] Talebiniz alındı – '.$this->inquiry->reference);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.receipt', text: 'mail.receipt-text');
    }
}
