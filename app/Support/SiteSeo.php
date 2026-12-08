<?php

namespace App\Support;

use App\Models\Content;
use App\Models\SiteSetting;

final class SiteSeo
{
    public static function paths(): array
    {
        $pages = ['/' => 'Ana Sayfa', '/iletisim' => 'İletişim', '/teklif' => 'Teklif Al', '/site-haritasi' => 'Site Haritası'];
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
        if ($site->preview) {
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
