<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['actor_id', 'event', 'subject_type', 'subject_id'];

    public function eventLabel(): string
    {
        return match ($this->event) {
            'created' => 'Oluşturuldu',
            'updated' => 'Güncellendi',
            'deleted' => 'Silindi',
            default => $this->event,
        };
    }

    public function subjectLabel(): string
    {
        return match ($this->subject_type) {
            'Content' => 'İçerik',
            'Inquiry' => 'Teklif veya mesaj',
            'MediaAsset' => 'Medya',
            'SiteRedirect' => 'Yönlendirme',
            'SiteSetting' => 'Site ayarı',
            'User' => 'Kullanıcı',
            default => $this->subject_type,
        };
    }
}
