<?php

namespace App\Filament\Resources\SeoResource\Pages;

use App\Filament\Pages\SeoAudit;
use App\Filament\Pages\StaticSeo;
use App\Filament\Resources\SeoResource;
use App\Filament\Resources\SiteRedirectResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;

class ManageSeo extends ManageRecords
{
    protected static string $resource = SeoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('audit')->label('SEO Denetimi')->url(SeoAudit::getUrl())->visible(fn () => SeoAudit::canAccess()),
            Action::make('staticSeo')->label('Sabit Sayfalar')->url(StaticSeo::getUrl())->visible(fn () => StaticSeo::canAccess()),
            Action::make('redirects')->label('301 Yönlendirmeleri')->url(SiteRedirectResource::getUrl())->visible(fn () => SiteRedirectResource::canAccess()),
            Action::make('sitemap')->label('Site Haritası')->url(url('/sitemap.xml'))->openUrlInNewTab(),
            Action::make('robots')->label('robots.txt')->url(url('/robots.txt'))->openUrlInNewTab(),
        ];
    }
}
