<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class SiteMetrics
{
    public const EVENTS = [
        'sessions' => 'Onaylı oturumlar', 'pageviews' => 'Sayfa görüntülemeleri',
        'phone' => 'Telefon tıklamaları', 'whatsapp' => 'WhatsApp tıklamaları',
        'quote' => 'Teklif bağlantısı tıklamaları', 'contact' => 'İletişim bağlantısı tıklamaları',
        'inquiry' => 'Başarılı form gönderimleri',
    ];
    private const SETTING = 'site_metrics';

    public static function allowed(Request $request): bool
    {
        return (bool) config('kristal.metrics_enabled') && $request->hasSession() && $request->header('Sec-GPC') !== '1'
            && $request->session()->get('site_metrics_consent') === true;
    }

    public static function record(Request $request, string $event): void
    {
        if (! self::allowed($request) || ! isset(self::EVENTS[$event]) || $event === 'sessions') {
            return;
        }
        $day = now()->toDateString();
        $sessionNew = $event === 'pageviews' && $request->session()->get('site_metrics_day') !== $day;
        DB::transaction(function () use ($day, $sessionNew, $event): void {
            $first = SiteSetting::firstOrCreate(['key' => self::SETTING], ['value' => []]);
            $record = SiteSetting::whereKey($first->id)->lockForUpdate()->firstOrFail();
            $values = array_filter($record->value ?? [], fn (string $date) => $date >= now()->subDays(89)->toDateString(), ARRAY_FILTER_USE_KEY);
            $values[$day][$event] = ($values[$day][$event] ?? 0) + 1;
            if ($sessionNew) {
                $values[$day]['sessions'] = ($values[$day]['sessions'] ?? 0) + 1;
            }
            $record->update(['value' => $values]);
        });
        if ($sessionNew) {
            $request->session()->put('site_metrics_day', $day);
        }
    }

    public static function lastThirtyDays(): array
    {
        $days = SiteSetting::where('key', self::SETTING)->value('value') ?? [];
        $since = now()->subDays(29)->toDateString();
        $totals = [];
        foreach ($days as $day => $counts) {
            if ($day >= $since) {
                foreach (array_intersect_key($counts, self::EVENTS) as $event => $count) {
                    $totals[$event] = ($totals[$event] ?? 0) + (int) $count;
                }
            }
        }

        return $totals;
    }
}
