<?php

namespace App\Models;

use App\Support\ProjectDocuments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Inquiry extends Model
{
    protected $fillable = [
        'name', 'company', 'email', 'phone', 'subject', 'message', 'status', 'kind',
        'reference', 'project', 'attachments', 'admin_notes', 'status_history',
    ];

    public const STATUSES = ['new' => 'Yeni', 'in_progress' => 'İşlemde', 'closed' => 'Kapandı'];

    public const QUOTE_STATUSES = [
        'new' => 'Yeni Talep', 'in_progress' => 'İnceleniyor', 'contacted' => 'Müşteriyle İletişime Geçildi',
        'prepared' => 'Teklif Hazırlandı', 'sent' => 'Teklif Gönderildi', 'approved' => 'Onaylandı',
        'rejected' => 'Reddedildi', 'closed' => 'Tamamlandı',
    ];

    protected function casts(): array
    {
        return ['project' => 'array', 'attachments' => 'array', 'status_history' => 'array'];
    }

    protected static function booted(): void
    {
        static::deleted(function (Inquiry $record): void {
            if ($record->attachments) {
                DB::afterCommit(fn () => (new ProjectDocuments)->discard($record->attachments));
            }
        });
    }

    public function statuses(): array
    {
        return $this->kind === 'quote' ? self::QUOTE_STATUSES : self::STATUSES;
    }
}
