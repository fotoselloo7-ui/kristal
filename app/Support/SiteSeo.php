<?php

namespace App\Support;

use App\Models\Content;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

final class SiteSeo
{
    public static function paths(): array
    {
        $pages = ['/' => 'Ana Sayfa', '/iletisim' => 'İletişim', '/teklif' => 'Teklif Al', '/destek' => 'Teknik Destek', '/site-haritasi' => 'Site Haritası'];
        foreach (config('kristal.collections') as [$slug, $title]) {
            $pages['/'.$slug] = $title;
        }

        return $pages;
    }

    public static function types(): array
    {
        return [...array_keys(config('kristal.collections')), 'service-category', 'product-category'];
    }

    public static function forPage(Site $site, ?Content $record = null): array
    {
        if ($site->preview && $record?->type !== 'post') {
            return [];
        }

        $settings = $record?->meta ?? [];
        if ($record === null && array_key_exists($site->path, self::paths())) {
            $settings = self::staticValues($site->locale)[$site->path] ?? [];
        }

        $settings = array_filter($settings, fn ($value) => filled($value));
        if (! self::validCanonical($settings['canonical'] ?? null)) {
            unset($settings['canonical']);
        }

        return $settings;
    }

    public static function description(Site $site, ?Content $record = null, ?string $fallback = null, ?string $title = null): string
    {
        if ($record) {
            $text = $record->excerpt ?: $record->body;
            if (filled($text)) {
                return Str::limit(Str::squish($text), 157, '…', preserveWords: true);
            }
        }
        if (filled($fallback)) {
            return $fallback;
        }
        if ($site->locale === 'tr') {
            $descriptions = [
                '/kurumsal' => 'Kristal Group’un endüstriyel soğutma, projelendirme ve ekipman seçimine yaklaşımını inceleyin.',
                '/hizmetler' => 'Soğuk odalar, hızlı soğutma, atmosfer kontrollü depolama ve iklimlendirme çözümlerini inceleyin.',
                '/urunler' => 'Soğutma grupları, kompresörler, evaporatörler, soğuk oda panelleri ve kapıları hakkında bilgi alın.',
                '/uygulamalar' => 'Gıda, tarım, soğuk zincir, et ve süt üretiminde endüstriyel soğutma uygulamalarını inceleyin.',
                '/referanslar' => 'Kristal Group’un yayıma açılan referanslarına bu bölümden ulaşabilirsiniz.',
                '/projeler' => 'Kristal Group’un yayıma açılan soğutma projelerine bu bölümden ulaşabilirsiniz.',
                '/blog' => 'Endüstriyel soğutma hakkında yayıma açılan Kristal Group yazılarını bulun.',
                '/e-katalog' => 'Kristal Group’un yayıma açılan ürün ve hizmet kataloglarına ulaşın.',
                '/yasal' => 'Kristal Group sitesinde yayıma açılan yasal bilgilere ulaşın.',
                '/destek' => 'Soğutma sisteminizle ilgili arıza, bakım ve teknik soruları Kristal Group’a iletin.',
                '/site-haritasi' => 'Kristal Group hizmetleri, ürünleri, uygulamaları ve iletişim sayfalarının dizini.',
                '/404' => 'Aradığınız sayfa bulunamadı. Kristal Group ana sayfasından mevcut bölümlere ulaşabilirsiniz.',
            ];
            if ($record && str_ends_with($record->type, '-category')) {
                return $record->label().' kategorisindeki Kristal Group çözümlerini ve seçeneklerini inceleyin.';
            }
            if (isset($descriptions[$site->path])) {
                return $descriptions[$site->path];
            }
        }

        return $title && $site->path !== '/' ? $title.' | '.$site->setting('title', 'Kristal Group') : ($site->setting('description') ?? 'Kristal Group');
    }

    public static function emptyCollection(Site $site, string $path, ?Content $record = null): bool
    {
        if ($record?->type && str_ends_with($record->type, '-category')) {
            $type = substr($record->type, 0, -strlen('-category'));

            return $site->records($type)->every(fn (Content $item) => ($item->meta['category'] ?? null) !== $record->slug);
        }
        if ($record === null) {
            foreach (config('kristal.collections') as $type => [$slug]) {
                if ($path === '/'.$slug) {
                    return $site->records($type)->isEmpty() && $site->records($type.'-category')->isEmpty();
                }
            }
        }

        return false;
    }

    public static function breadcrumbs(Site $site, string $title, ?array $parent = null): array
    {
        $crumbs = [[$site->text('search_home'), '/']];
        if ($parent !== null) {
            $crumbs[] = $parent;
        }
        $crumbs[] = [$title, $site->path];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                fn (array $crumb, int $index) => [
                    '@type' => 'ListItem', 'position' => $index + 1, 'name' => $crumb[0], 'item' => $site->seoLink($crumb[1]),
                ],
                $crumbs,
                array_keys($crumbs),
            ),
        ];
    }

    public static function settingKey(string $locale): string
    {
        return $locale === 'tr' ? 'seo_pages' : 'seo_pages_'.$locale;
    }

    public static function staticValues(string $locale = 'tr'): array
    {
        return SiteSetting::where('key', self::settingKey($locale))->value('value') ?? [];
    }

    public static function indexable(string $path, string $locale, ?Content $record, ?array $statics = null): bool
    {
        $meta = $record?->meta ?? ($statics ?? self::staticValues($locale))[$path] ?? [];

        if (! empty($meta['noindex'])) {
            return false;
        }
        if (! self::validCanonical($meta['canonical'] ?? null) || $meta['canonical'] === $path) {
            return true;
        }
        $languages = SiteLanguages::all();

        return self::canonicalPath($meta['canonical'], $locale, $languages) === SiteLanguages::path($path, $locale, $languages[$locale] ?? []);
    }

    public static function canonicalPath(string $path, string $locale, array $languages): string
    {
        if (preg_match('~^/([a-z]{2})(?:/(.*))?$~D', $path, $parts) && isset($languages[$parts[1]]) && $parts[1] !== 'tr'
            && SiteLanguages::published($parts[1], $languages[$parts[1]])
            && SiteLanguages::logical($parts[2] ?? '', $parts[1], $languages[$parts[1]]) !== null) {
            return $path;
        }

        return SiteLanguages::path($path, $locale, $languages[$locale] ?? []);
    }

    public static function validCanonical(mixed $value): bool
    {
        return Site::internalPath($value) && ! str_contains($value, '#');
    }
}
