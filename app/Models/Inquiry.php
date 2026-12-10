<?php

namespace App\Models;

use App\Support\ProjectDocuments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Inquiry extends Model
{
    protected $fillable = [
        'name', 'company', 'email', 'phone', 'subject', 'message', 'status', 'kind',
        'reference', 'project', 'attachments', 'admin_notes', 'status_history', 'source',
    ];

    public const SOURCES = [
        'home' => 'Ana sayfa', 'quote' => 'Teklif sayfası', 'product' => 'Ürün sayfası',
        'service' => 'Hizmet sayfası', 'contact' => 'İletişim sayfası', 'other' => 'Diğer',
    ];

    public const NOTIFICATIONS = [
        'sent' => 'E-posta gönderildi', 'failed' => 'Gönderim başarısız', 'not_configured' => 'SMTP bekleniyor',
    ];

    public const STATUSES = ['new' => 'Yeni', 'in_progress' => 'İşlemde', 'closed' => 'Kapandı'];

    public const QUOTE_STATUSES = [
        'new' => 'Yeni Talep', 'in_progress' => 'İnceleniyor', 'contacted' => 'Müşteriyle İletişime Geçildi',
        'prepared' => 'Teklif Hazırlandı', 'sent' => 'Teklif Gönderildi', 'approved' => 'Onaylandı',
        'rejected' => 'Reddedildi', 'closed' => 'Tamamlandı',
    ];

    protected function casts(): array
    {
        return ['project' => 'array', 'attachments' => 'array', 'status_history' => 'array', 'notified_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::deleted(function (Inquiry $record): void {
            if ($record->attachments) {
                DB::afterCommit(fn () => (new ProjectDocuments)->discard($record->attachments));
            }
        });
    }

    public static function newReference(): string
    {
        do {
            $reference = 'KG-'.strtoupper(\Illuminate\Support\Str::random(8));
        } while (self::where('reference', $reference)->exists());

        return $reference;
    }

    public function statuses(): array
    {
        return $this->kind === 'quote' ? self::QUOTE_STATUSES : self::STATUSES;
    }
}
