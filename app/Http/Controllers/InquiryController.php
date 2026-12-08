<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Support\SmtpSettings;
use App\Support\Site;
use App\Support\SiteMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class InquiryController
{
    public function store(Request $request): RedirectResponse
    {
        $site = $request->attributes->get('inquirySite');
        try {
            $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'required_without:email', 'string', 'regex:/^\+?[0-9() .-]{7,25}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
        ], [], [
            'name' => 'ad soyad', 'company' => 'firma', 'email' => 'e-posta', 'phone' => 'telefon',
            'subject' => 'konu', 'message' => 'mesaj', 'privacy' => 'bilgilendirme onayı',
            ]);
        } catch (ValidationException $error) {
            if ($site instanceof Site) {
                $messages = array_fill_keys(array_keys($error->errors()), $site->text('form_error'));
                throw ValidationException::withMessages($messages)->redirectTo($site->link($site->path));
            }
            throw $error;
        }

        $kind = $request->route('kind');
        $inquiry = Inquiry::create(collect($data)->except('privacy', 'website')->all() + ['kind' => $kind]);
        rescue(fn () => SiteMetrics::record($request, 'inquiry'), report: false);

        try {
            $settings = SmtpSettings::current();
            if ($recipient = $settings['recipient'] ?? config('kristal.inquiry_recipient')) {
                SmtpSettings::mailer($settings)->raw("Yönetim panelinde yeni bir kayıt var.\n".url('/admin/inquiries')."\nKayıt numarası: ".$inquiry->id, function ($message) use ($recipient, $kind): void {
                    $message->to($recipient)->subject($kind === 'quote' ? 'Yeni teklif talebi' : 'Yeni iletişim mesajı');
                });
            }
        } catch (Throwable $error) {
            report(new \RuntimeException('Talep bildirimi gönderilemedi ('.$error::class.').'));
        }

        return redirect()->to($site instanceof Site ? $site->link($site->path) : ($kind === 'quote' ? '/teklif' : '/iletisim'))
            ->with('inquiry_received', true);
    }
}
