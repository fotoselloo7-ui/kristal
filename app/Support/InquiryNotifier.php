<?php

namespace App\Support;

use App\Filament\Resources\MessageInquiryResource;
use App\Filament\Resources\QuoteInquiryResource;
use App\Filament\Resources\SupportInquiryResource;
use App\Mail\InquiryNotification;
use App\Mail\InquiryReceipt;
use App\Mail\InquiryReply;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

final class InquiryNotifier
{
    /**
     * Sends the stored inquiry to the company mailbox. The record is already saved, so a mail
     * failure only changes its notification state and can be retried from the panel.
     */
    public static function send(Inquiry $inquiry, bool $receipt = true): string
    {
        $settings = SmtpSettings::current();
        $identity = SiteSetting::where('key', 'identity')->value('value') ?? [];
        $recipient = self::recipient($settings, $identity);
        $error = null;

        if (! $recipient || (empty($settings['enabled']) && config('mail.default') === 'log')) {
            $status = 'not_configured';
        } else {
            try {
                SmtpSettings::mailer($settings)->to($recipient)->send(new InquiryNotification($inquiry, self::panelUrl($inquiry)));
                $status = 'sent';
            } catch (Throwable $failure) {
                $status = 'failed';
                $error = class_basename($failure);
                report(new \RuntimeException('Talep bildirimi gönderilemedi ('.$failure::class.').'));
            }
        }

        $inquiry->forceFill([
            'notification_status' => $status,
            'notification_error' => $error,
            'notification_attempts' => $inquiry->notification_attempts + 1,
            'notified_at' => $status === 'sent' ? now() : $inquiry->notified_at,
        ])->saveQuietly();

        if ($status === 'sent' && $receipt && ! empty($settings['send_receipt']) && self::validAddress($inquiry->email)) {
            rescue(fn () => SmtpSettings::mailer($settings)->to($inquiry->email)->send(new InquiryReceipt($inquiry, $identity)), report: false);
        }

        return $status;
    }

    /**
     * Mails an answer written in the panel. It is kept on the record only when the mail server accepted it,
     * so the history never shows something the sender did not receive.
     */
    public static function reply(Inquiry $inquiry, string $body, ?int $userId): string
    {
        if (! self::validAddress($inquiry->email)) {
            return 'no_email';
        }
        $settings = SmtpSettings::current();
        if (empty($settings['enabled']) && config('mail.default') === 'log') {
            return 'not_configured';
        }
        $identity = SiteSetting::where('key', 'identity')->value('value') ?? [];
        try {
            SmtpSettings::mailer($settings)->to($inquiry->email)->send(new InquiryReply($inquiry, $body, self::recipient($settings, $identity)));
        } catch (Throwable $failure) {
            report(new \RuntimeException('Talep yanıtı gönderilemedi ('.$failure::class.').'));

            return 'failed';
        }

        DB::transaction(function () use ($inquiry, $body, $userId): void {
            $current = Inquiry::query()->lockForUpdate()->findOrFail($inquiry->id);
            $current->replies = [...($current->replies ?? []), ['body' => $body, 'at' => now()->toIso8601String(), 'user_id' => $userId]];
            $status = $current->kind === 'quote'
                ? (in_array($current->status, ['new', 'in_progress'], true) ? 'contacted' : $current->status)
                : ($current->status === 'closed' ? 'closed' : 'answered');
            if ($current->kind === 'quote' && $status !== $current->status) {
                $current->status_history = [...($current->status_history ?? []), ['status' => $status, 'at' => now()->toIso8601String(), 'user_id' => $userId]];
            }
            $current->status = $status;
            $current->save();
        });

        return 'sent';
    }

    private static function recipient(array $settings, array $identity): ?string
    {
        return ($settings['recipient'] ?? null) ?: config('kristal.inquiry_recipient') ?: ($identity['email'] ?? null);
    }

    public static function validAddress(?string $email): bool
    {
        return $email !== null && Validator::make(['email' => $email], ['email' => 'required|email:rfc'])->passes();
    }

    /** Built from APP_URL so a forged Host header cannot redirect the administrator. */
    private static function panelUrl(Inquiry $inquiry): string
    {
        $resource = match ($inquiry->kind) {
            'quote' => QuoteInquiryResource::class,
            'support' => SupportInquiryResource::class,
            default => MessageInquiryResource::class,
        };
        $url = parse_url($resource::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $inquiry->id], panel: 'admin'));

        return rtrim((string) config('app.url'), '/').($url['path'] ?? '/admin').(isset($url['query']) ? '?'.$url['query'] : '');
    }
}
