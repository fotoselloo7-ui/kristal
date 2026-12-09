<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Support\ProjectDocuments;
use App\Support\ProjectQuote;
use App\Support\SmtpSettings;
use App\Support\Site;
use App\Support\SiteMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class InquiryController
{
    public function store(Request $request): RedirectResponse
    {
        $site = $request->attributes->get('inquirySite');
        $kind = $request->route('kind');
        $quote = $kind === 'quote';
        $quoteSite = $quote ? ($site ?? new Site(path: '/teklif')) : null;
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'required_without:email', 'string', 'regex:/^\+?[0-9() .-]{7,25}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
        ];
        $labels = [
            'name' => 'ad soyad', 'company' => 'firma', 'email' => 'e-posta', 'phone' => 'telefon',
            'subject' => 'konu', 'message' => 'mesaj', 'privacy' => 'bilgilendirme onayı',
        ];
        if ($quoteSite) {
            $rules += ProjectQuote::rules($quoteSite);
            $rules['subject'] = ['prohibited'];
            foreach ([...ProjectQuote::FIELDS, 'message', 'attachments', 'attachments.*'] as $field) {
                $labels[$field] = $quoteSite->text('quote_'.strtok($field, '.'));
            }
        }
        try {
            $data = $quoteSite
                ? $request->validateWithBag('quote', $rules, [], $labels)
                : $request->validate($rules, [], $labels);
        } catch (ValidationException $error) {
            if ($site instanceof Site) {
                $messages = array_fill_keys(array_keys($error->errors()), $site->text('form_error'));
                throw ValidationException::withMessages($messages)->errorBag($quote ? 'quote' : 'default')->redirectTo($site->link($site->path));
            }
            if ($quoteSite) {
                throw $error->redirectTo($quoteSite->link($quoteSite->path));
            }

            throw $error;
        }

        $base = Arr::only($data, ['name', 'company', 'email', 'phone', 'subject', 'message']) + ['kind' => $kind];
        $inquiry = $quoteSite ? $this->storeQuote($quoteSite, $base, $data) : Inquiry::create($base);
        rescue(fn () => SiteMetrics::record($request, 'inquiry'), report: false);

        try {
            $settings = SmtpSettings::current();
            if ($recipient = $settings['recipient'] ?? config('kristal.inquiry_recipient')) {
                SmtpSettings::mailer($settings)->raw("Yönetim panelinde yeni bir kayıt var.\n".url('/admin/inquiries')."\nKayıt numarası: ".($inquiry->reference ?? $inquiry->id), function ($message) use ($recipient, $kind): void {
                    $message->to($recipient)->subject($kind === 'quote' ? 'Yeni teklif talebi' : 'Yeni iletişim mesajı');
                });
            }
        } catch (Throwable $error) {
            report(new \RuntimeException('Talep bildirimi gönderilemedi ('.$error::class.').'));
        }

        return redirect()->to($site instanceof Site ? $site->link($site->path) : ($kind === 'quote' ? '/teklif' : '/iletisim'))
            ->with($quote ? ['quote_received' => $inquiry->reference] : ['inquiry_received' => true]);
    }

    private function storeQuote(Site $site, array $base, array $data): Inquiry
    {
        $reference = 'KG-'.Str::ulid();
        $project = Arr::only($data, ProjectQuote::FIELDS);
        if (filled($project['service'] ?? null)) {
            $project['service_title'] = $site->record('service', $project['service'])->label();
        }

        $documents = new ProjectDocuments;
        $attachments = $documents->store($data['attachments'] ?? [], $reference);
        try {
            return DB::transaction(fn () => Inquiry::create($base + [
                'reference' => $reference,
                'project' => $project,
                'attachments' => $attachments,
                'status' => 'new',
                'status_history' => [['status' => 'new', 'at' => now()->toIso8601String()]],
            ]));
        } catch (Throwable $error) {
            $documents->discard($attachments);

            throw $error;
        }
    }
}
