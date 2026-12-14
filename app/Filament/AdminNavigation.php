<?php

namespace App\Filament;

use App\Filament\Pages\Backups;
use App\Filament\Pages\BrandSettings;
use App\Filament\Pages\EmailSignature;
use App\Filament\Pages\Languages;
use App\Filament\Pages\LicenseManagement;
use App\Filament\Pages\FooterSettings;
use App\Filament\Pages\LocationSettings;
use App\Filament\Pages\SocialSettings;
use App\Filament\Pages\ReviewSettings;
use App\Filament\Pages\SeoAudit;
use App\Filament\Pages\ManagementDashboard;
use App\Filament\Pages\StaticSeo;
use App\Filament\Pages\SystemMail;
use App\Filament\Resources\ActivityLogResource;
use App\Filament\Resources\ApplicationResource;
use App\Filament\Resources\BenefitResource;
use App\Filament\Resources\BlogResource;
use App\Filament\Resources\CatalogResource;
use App\Filament\Resources\CorporateResource;
use App\Filament\Resources\HomeSectionResource;
use App\Filament\Resources\LegalResource;
use App\Filament\Resources\MediaAssetResource;
use App\Filament\Resources\MenuResource;
use App\Filament\Resources\MessageInquiryResource;
use App\Filament\Resources\ProductCategoryResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\QuoteInquiryResource;
use App\Filament\Resources\ReferenceResource;
use App\Filament\Resources\SeoResource;
use App\Filament\Resources\ServiceCategoryResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\SiteRedirectResource;
use App\Filament\Resources\SiteSettingResource;
use App\Filament\Resources\SlideResource;
use App\Filament\Resources\SupportInquiryResource;
use App\Filament\Resources\UserResource;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;

final class AdminNavigation
{
    public static function build(NavigationBuilder $builder): NavigationBuilder
    {
        $general = [
            ...self::items([ManagementDashboard::class => ['Yönetim Merkezi', 'squares-2x2']]),
            NavigationItem::make('Siteyi Görüntüle')->icon('heroicon-o-arrow-top-right-on-square')->url(url('/'), true),
        ];
        $system = self::items([
            UserResource::class => ['Kullanıcılar ve Yetkiler', 'users'],
            SystemMail::class => ['SMTP Ayarları', 'paper-airplane'],
            EmailSignature::class => ['E-posta İmzası', 'pencil-square'],
            LicenseManagement::class => ['Lisans Yönetimi', 'key'],
            Backups::class => ['Yedekleme', 'circle-stack'],
            ActivityLogResource::class => ['İşlem Kayıtları', 'clipboard-document-list'],
        ]);
        if (auth()->user()?->is_admin === true) {
            $system[] = NavigationItem::make('Sistem Durumu')->icon('heroicon-o-signal')
                ->url(ManagementDashboard::getUrl().'#sistem-durumu');
        }

        return $builder->groups([
            self::group('Genel Yönetim', $general),
            self::group('Müşteri Yönetimi', self::items([
                QuoteInquiryResource::class => ['Teklif Talepleri', 'document-currency-dollar'],
                MessageInquiryResource::class => ['İletişim Mesajları', 'envelope'],
                SupportInquiryResource::class => ['Destek Talepleri', 'lifebuoy'],
            ])),
            self::group('İçerik Yönetimi', self::items([
                HomeSectionResource::class => ['Ana Sayfa Yönetimi', 'home'],
                SlideResource::class => ['Slider Yönetimi', 'photo'],
                CorporateResource::class => ['Kurumsal Sayfalar', 'building-office'],
                ServiceResource::class => ['Hizmet Yönetimi', 'wrench-screwdriver'],
                ProductResource::class => ['Ürün Yönetimi', 'cube'],
                ApplicationResource::class => ['Uygulama Alanları', 'squares-plus'],
                ProjectResource::class => ['Proje Yönetimi', 'briefcase'],
                ReferenceResource::class => ['Referans Yönetimi', 'star'],
                BlogResource::class => ['Blog Yönetimi', 'newspaper'],
                CatalogResource::class => ['Katalog Yönetimi', 'book-open'],
                MediaAssetResource::class => ['Medya Kütüphanesi', 'folder-open'],
                BenefitResource::class => ['Avantajlar', 'shield-check'],
                ServiceCategoryResource::class => ['Hizmet Kategorileri', 'rectangle-group'],
                ProductCategoryResource::class => ['Ürün Kategorileri', 'cube-transparent'],
                LegalResource::class => ['Yasal Sayfalar', 'scale'],
            ])),
            self::group('Site Yönetimi', self::items([
                MenuResource::class => ['Menü Yönetimi', 'bars-3-bottom-left'],
                Languages::class => ['Dil Yönetimi', 'language'],
                SeoResource::class => ['SEO Merkezi', 'magnifying-glass'],
                SeoAudit::class => ['SEO Denetimi', 'clipboard-document-check'],
                SiteRedirectResource::class => ['URL Yönlendirmeleri', 'arrows-right-left'],
                BrandSettings::class => ['Marka ve Görünüm', 'swatch'],
                SiteSettingResource::class => ['Site Ayarları', 'adjustments-horizontal'],
                LocationSettings::class => ['Konum ve Harita', 'map-pin'],
                SocialSettings::class => ['Sosyal Medya', 'share'],
                FooterSettings::class => ['Footer (Alt Bölüm)', 'rectangle-stack'],
                ReviewSettings::class => ['Müşteri Yorumları', 'chat-bubble-left-right'],
                StaticSeo::class => ['Sabit Sayfa SEO', 'document-magnifying-glass'],
            ])),
            self::group('Sistem ve Güvenlik', $system),
        ]);
    }

    private static function group(string $label, array $items): NavigationGroup
    {
        return NavigationGroup::make($label)->items($items);
    }

    private static function items(array $modules): array
    {
        $items = [];
        foreach ($modules as $module => [$label, $icon]) {
            if ($module::canAccess()) {
                $item = $module::getNavigationItems()[0];
                $items[] = $item->label($label)->icon('heroicon-o-'.$icon)->activeIcon(null)->parentItem(null);
            }
        }

        return $items;
    }
}
