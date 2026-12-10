<?php

namespace App\Mail;

use App\Models\Inquiry;
use App\Support\InquiryNotifier;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryNotification extends Mailable
{
    public function __construct(public Inquiry $inquiry, public string $panelUrl) {}

    public function envelope(): Envelope
    {
        $heading = $this->inquiry->kind === 'quote' ? 'Yeni Teklif Talebi' : 'Yeni İletişim Mesajı';

        // The visitor address is only a reply target; the sender stays the company mailbox.
        return new Envelope(
            subject: '[Kristal Group] '.$heading.' – '.$this->inquiry->reference,
            replyTo: InquiryNotifier::validAddress($this->inquiry->email)
                ? [new Address($this->inquiry->email, str_replace(["\r", "\n"], ' ', $this->inquiry->name))]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.inquiry', text: 'mail.inquiry-text', with: ['rows' => $this->rows()]);
    }

    /** @return array<string, string> */
    public function rows(): array
    {
        $inquiry = $this->inquiry;
        $project = $inquiry->project ?? [];

        return array_filter([
            'Talep numarası' => $inquiry->reference,
            'Gönderim tarihi' => $inquiry->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i'),
            'Geldiği sayfa' => Inquiry::SOURCES[$inquiry->source] ?? null,
            'Ad soyad' => $inquiry->name,
            'Firma' => $inquiry->company,
            'Telefon' => $inquiry->phone,
            'E-posta' => $inquiry->email,
            'Konu' => $inquiry->subject,
            'Hizmet' => $project['service_title'] ?? null,
            'Ürün' => $project['product_title'] ?? null,
            'Proje lokasyonu' => implode(' / ', array_filter([$project['location'] ?? null, $project['district'] ?? null, $project['province'] ?? null, $project['country'] ?? null])),
            'Sektör' => $project['sector'] ?? null,
            'Yaklaşık alan (m²)' => $project['area'] ?? null,
            'Yaklaşık hacim (m³)' => $project['volume'] ?? null,
            'Hedef sıcaklık' => $project['temperature'] ?? null,
            'Tahmini kapasite' => $project['capacity'] ?? null,
            'Planlanan başlangıç' => $project['start_date'] ?? null,
            'Belgeler' => $inquiry->attachments ? count($inquiry->attachments).' dosya (yönetim panelinden indirilir)' : null,
        ], fn ($value) => filled($value));
    }
}
