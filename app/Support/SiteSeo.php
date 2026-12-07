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
            $settings = self::staticValues()[$site->path] ?? [];
        }

        $settings = array_filter($settings, fn ($value) => filled($value));
        if (! self::validCanonical($settings['canonical'] ?? null)) {
            unset($settings['canonical']);
        }

        return $settings;
    }

    public static function staticValues(): array
    {
        return SiteSetting::where('key', 'seo_pages')->value('value') ?? [];
    }

    public static function validCanonical(mixed $value): bool
    {
        return Site::internalPath($value) && ! str_contains($value, '#');
    }
}
