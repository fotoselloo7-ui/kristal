<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController
{
    public function store(Request $request): RedirectResponse
    {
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

        $kind = $request->route('kind');
        $inquiry = Inquiry::create(collect($data)->except('privacy', 'website')->all() + ['kind' => $kind]);

        if ($recipient = config('kristal.inquiry_recipient')) {
            try {
                Mail::raw("Yönetim panelinde yeni bir kayıt var.\n".url('/admin/inquiries')."\nKayıt numarası: ".$inquiry->id, function ($message) use ($recipient, $kind): void {
                    $message->to($recipient)->subject($kind === 'quote' ? 'Yeni teklif talebi' : 'Yeni iletişim mesajı');
                });
            } catch (Throwable $error) {
                report($error);
            }
        }

        return redirect()->to($kind === 'quote' ? '/teklif' : '/iletisim')->with('inquiry_received', true);
    }
}
