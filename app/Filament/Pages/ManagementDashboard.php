<?php

namespace App\Filament\Pages;

use App\Filament\Resources\BlogResource;
use App\Filament\Resources\MediaAssetResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\QuoteInquiryResource;
use App\Filament\Resources\SeoResource;
use App\Filament\Resources\ServiceResource;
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
use App\Support\SmtpSettings;
use Filament\Pages\Dashboard;
use Illuminate\Support\Facades\DB;

class ManagementDashboard extends Dashboard
{
    protected static ?string $title = 'Yönetim Merkezi';
    protected static ?string $navigationLabel = 'Yönetim Merkezi';
    protected string $view = 'filament.pages.management-dashboard';

    public function getSubheading(): ?string
    {
        return 'Web sitenizin içeriklerini ve gelen talepleri yönetin.';
    }

    protected function getViewData(): array
    {
        $records = Content::whereIn('type', SiteSeo::types())->get(['id', 'type', 'locale', 'status', 'published_at', 'meta']);
        $languages = SiteLanguages::all();
        $published = $records->filter(fn (Content $record) =>
            isset($languages[$record->locale]) && SiteLanguages::published($record->locale, $languages[$record->locale])
            && $record->status === 'published' && (! $record->published_at || $record->published_at->lte(now())));
        $admin = auth()->user()?->is_admin === true;
        $services = $published->where('type', 'service')->count();
        $total = $published->count();
        $seoComplete = $published->filter(fn (Content $record) =>
            filled($record->meta['seo_title'] ?? null) && filled($record->meta['seo_description'] ?? null))->count();
        $kpis = [
            ['label' => 'Yayındaki içerikler', 'value' => $total, 'icon' => 'rectangle-stack', 'tone' => 'cyan', 'url' => SeoResource::getUrl()],
            ['label' => 'Hizmetler', 'value' => $services, 'icon' => 'wrench-screwdriver', 'tone' => 'blue', 'url' => ServiceResource::getUrl()],
            ['label' => 'Ürünler', 'value' => $published->where('type', 'product')->count(), 'icon' => 'cube', 'tone' => 'amber', 'url' => ProductResource::getUrl()],
            $admin
                ? ['label' => 'Yeni teklifler', 'value' => Inquiry::where('kind', 'quote')->where('status', 'new')->count(),
                    'icon' => 'inbox', 'tone' => 'green', 'url' => QuoteInquiryResource::getUrl()]
                : ['label' => 'Taslak içerikler', 'value' => $records->where('status', 'draft')->count(),
                    'icon' => 'document', 'tone' => 'green', 'url' => SeoResource::getUrl()],
        ];
        $translations = [];
        $sources = $published->where('locale', 'tr')->pluck('id');
        foreach ($languages as $locale => $language) {
            if ($locale !== 'tr') {
                $translated = $records->where('locale', $locale)->filter(fn (Content $record) =>
                    $record->status === 'published' && (! $record->published_at || $record->published_at->lte(now())))
                    ->map(fn (Content $record) => (int) ($record->meta['translation_of'] ?? 0));
                $languageLabel = match ($locale) {
                    'en' => 'İngilizce', 'de' => 'Almanca', 'ru' => 'Rusça', default => $language['name'],
                };
                $translations[$languageLabel] = $sources->count() - $sources->diff($translated)->count();
            }
        }
        $shortcuts = collect([
            ServiceResource::class => ['Yeni Hizmet', 'wrench-screwdriver', 'create'],
            ProductResource::class => ['Yeni Ürün', 'cube', 'create'],
            BlogResource::class => ['Blog Yazısı', 'newspaper', 'create'],
            SlideResource::class => ['Slider Yönetimi', 'photo', null],
            MediaAssetResource::class => ['Medya Yükle', 'arrow-up-tray', 'create'],
            SeoResource::class => ['SEO Merkezi', 'magnifying-glass', null],
        ])->filter(fn ($item, $module) => $module::canAccess() && ($item[2] === null || $module::canCreate()))
            ->map(fn ($item, $module) => [
                'label' => $item[0], 'icon' => $item[1],
                'url' => $module::getUrl(parameters: $item[2] ? ['action' => $item[2]] : []),
            ]);
        $data = [
            'kpis' => $kpis, 'admin' => $admin, 'shortcuts' => $shortcuts,
            'health' => [
                ['label' => 'SEO bilgileri', 'value' => $seoComplete, 'total' => $total, 'url' => SeoResource::getUrl()],
                ['label' => 'Yayımlanan hizmetler', 'value' => $services, 'total' => $records->where('type', 'service')->count(), 'url' => ServiceResource::getUrl()],
                ...collect($translations)->map(fn ($count, $language) => [
                    'label' => $language.' çevirileri', 'value' => $count, 'total' => $sources->count(), 'url' => Languages::getUrl(),
                ])->values(),
            ],
        ];
        if (! $admin) {
            return $data;
        }

        $files = [...app(DatabaseBackup::class)->files(), ...app(MediaBackup::class)->files()];
        $modified = collect($files)->map(fn (string $file) => @filemtime(storage_path('app/private/backups/'.$file)))->filter()->max();
        $recent = ActivityLog::query()->leftJoin('users', 'users.id', '=', 'activity_logs.actor_id')
            ->latest('activity_logs.id')->limit(8)
            ->get(['activity_logs.event', 'activity_logs.subject_type', 'activity_logs.subject_id', 'activity_logs.created_at', 'users.name as actor']);

        $license = app(NetveraLicense::class);

        return array_replace($data, [
            'recent' => $recent, 'lastBackup' => $modified ? \Illuminate\Support\Carbon::createFromTimestamp($modified, 'Europe/Istanbul')->format('d.m.Y H:i') : 'Henüz yedek yok',
            'license' => $license->statusMessage(),
            'licenseTone' => match ($license->details()['status']) {
                'active' => 'green', 'expired', 'revoked', 'suspended', 'invalid' => 'red', default => 'amber',
            },
            'healthy' => rescue(fn () => DB::connection()->getPdo() && is_writable(storage_path('framework'))
                && PHP_VERSION_ID >= 80300 && function_exists('imagewebp') && class_exists(\ZipArchive::class), false, report: false),
            'smtpConfigured' => (bool) (SmtpSettings::current()['enabled'] ?? false),
            'recentQuotes' => Inquiry::where('kind', 'quote')->latest()->limit(5)->get(['id', 'reference', 'status', 'created_at', 'kind']),
            'metricsEnabled' => config('kristal.metrics_enabled'),
            'metrics' => SiteMetrics::lastThirtyDays(),
            'metricLabels' => SiteMetrics::EVENTS,
        ]);
    }
}
