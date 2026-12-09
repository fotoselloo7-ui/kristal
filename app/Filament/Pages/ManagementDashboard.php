<?php

namespace App\Filament\Pages;

use App\Filament\Resources\BlogResource;
use App\Filament\Resources\HomeSectionResource;
use App\Filament\Resources\InquiryResource;
use App\Filament\Resources\MediaAssetResource;
use App\Filament\Resources\MenuResource;
use App\Filament\Resources\SeoResource;
use App\Filament\Resources\SlideResource;
use App\Models\ActivityLog;
use App\Models\Content;
use App\Models\Inquiry;
use App\Support\DatabaseBackup;
use App\Support\MediaBackup;
use App\Support\NetveraLicense;
use App\Support\SiteLanguages;
use App\Support\SiteMetrics;
use App\Support\SiteSeo;
use Filament\Pages\Dashboard;
use Illuminate\Support\Facades\DB;

class ManagementDashboard extends Dashboard
{
    protected static ?string $title = 'Yönetim Merkezi';
    protected static ?string $navigationLabel = 'Yönetim Merkezi';
    protected string $view = 'filament.pages.management-dashboard';

    protected function getViewData(): array
    {
        $records = Content::whereIn('type', SiteSeo::types())->get(['id', 'type', 'locale', 'status', 'published_at', 'meta']);
        $languages = SiteLanguages::all();
        $published = $records->filter(fn (Content $record) =>
            isset($languages[$record->locale]) && SiteLanguages::published($record->locale, $languages[$record->locale])
            && $record->status === 'published' && (! $record->published_at || $record->published_at->lte(now())));
        $admin = auth()->user()?->is_admin === true;
        $counts = [
            'Yayındaki içerikler' => $published->count(),
            'Taslak içerikler' => $records->where('status', 'draft')->count(),
            'Yayındaki hizmetler' => $published->where('type', 'service')->count(),
            'Yayındaki ürünler' => $published->where('type', 'product')->count(),
            'SEO bilgisi eksik içerikler' => $records->filter(fn (Content $record) =>
                blank($record->meta['seo_title'] ?? null) || blank($record->meta['seo_description'] ?? null))->count(),
        ];
        $missing = [];
        $sources = $published->where('locale', 'tr')->pluck('id');
        foreach ($languages as $locale => $language) {
            if ($locale !== 'tr') {
                $translated = $records->where('locale', $locale)->filter(fn (Content $record) =>
                    $record->status === 'published' && (! $record->published_at || $record->published_at->lte(now())))
                    ->map(fn (Content $record) => (int) ($record->meta['translation_of'] ?? 0));
                $missing[$language['name']] = $sources->diff($translated)->count();
            }
        }
        $shortcuts = collect([
            HomeSectionResource::class => 'heroicon-o-home', SlideResource::class => 'heroicon-o-photo',
            BlogResource::class => 'heroicon-o-newspaper', MenuResource::class => 'heroicon-o-bars-3',
            MediaAssetResource::class => 'heroicon-o-folder', InquiryResource::class => 'heroicon-o-inbox',
            SeoResource::class => 'heroicon-o-magnifying-glass', BrandSettings::class => 'heroicon-o-paint-brush',
        ])->filter(fn ($icon, $module) => $module::canAccess())
            ->map(fn ($icon, $module) => ['icon' => $icon, 'label' => $module::getNavigationLabel(), 'url' => $module::getUrl()]);
        $data = ['counts' => $counts, 'missing' => $missing, 'admin' => $admin, 'shortcuts' => $shortcuts];
        if (! $admin) {
            return $data;
        }

        $files = [...app(DatabaseBackup::class)->files(), ...app(MediaBackup::class)->files()];
        $modified = collect($files)->map(fn (string $file) => @filemtime(storage_path('app/private/backups/'.$file)))->filter()->max();
        $recent = ActivityLog::query()->leftJoin('users', 'users.id', '=', 'activity_logs.actor_id')
            ->latest('activity_logs.id')->limit(8)
            ->get(['activity_logs.event', 'activity_logs.subject_type', 'activity_logs.subject_id', 'activity_logs.created_at', 'users.name as actor']);

        return array_replace($data, [
            'counts' => $counts + [
                'Yeni teklifler' => Inquiry::where('kind', 'quote')->where('status', 'new')->count(),
                'Bekleyen mesajlar' => Inquiry::where('kind', 'message')->whereIn('status', ['new', 'in_progress'])->count(),
            ],
            'recent' => $recent, 'lastBackup' => $modified ? date('d.m.Y H:i', $modified) : 'Henüz yedek yok',
            'license' => app(NetveraLicense::class)->statusMessage(),
            'healthy' => rescue(fn () => DB::connection()->getPdo() && is_writable(storage_path('framework'))
                && PHP_VERSION_ID >= 80300 && function_exists('imagewebp') && class_exists(\ZipArchive::class), false, report: false),
            'metricsEnabled' => config('kristal.metrics_enabled'),
            'metrics' => SiteMetrics::lastThirtyDays(),
            'metricLabels' => SiteMetrics::EVENTS,
        ]);
    }
}
