<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

final class SmtpSettings
{
    public static function current(): array
    {
        return SiteSetting::where('key', 'smtp')->value('value') ?? [];
    }

    public static function mailer(array $settings): Mailer
    {
        if (empty($settings['enabled'])) {
            return Mail::mailer();
        }

        $mailer = Mail::build([
            'transport' => 'smtp',
            'scheme' => $settings['scheme'],
            'host' => $settings['host'],
            'port' => (int) $settings['port'],
            'username' => $settings['username'] ?? null,
            'password' => empty($settings['encrypted_password']) ? null : Crypt::decryptString($settings['encrypted_password']),
            'require_tls' => true,
            'timeout' => 10,
        ]);
        $mailer->alwaysFrom($settings['from'], config('app.name'));

        return $mailer;
    }
}
