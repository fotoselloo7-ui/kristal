<?php

namespace App\Support;

use App\Models\SiteSetting;

/** The signature line at the very bottom of every page, edited in the panel. An empty text hides it. */
final class FooterCredit
{
    public const KEY = 'footer';

    public const URL_PATTERN = '~^https://[^\s"\'<>]+$~D';

    public static function defaults(): array
    {
        return ['credit_text' => 'NetVera Teknoloji Yazılım tarafından özenle tasarlanmıştır', 'credit_url' => 'https://netvera.tr'];
    }

    /** Saved values over the defaults; a cleared field stays cleared. */
    public static function values(bool $offline = false): array
    {
        $saved = $offline ? [] : (SiteSetting::where('key', self::KEY)->value('value') ?? []);

        return array_replace(self::defaults(), array_intersect_key($saved, self::defaults()));
    }

    /** The panel text is Turkish; other languages use their own wording with the same link. */
    public static function current(string $locale = 'tr', bool $offline = false): ?array
    {
        $values = self::values($offline);
        $text = trim((string) $values['credit_text']);
        if ($text === '') {
            return null;
        }
        if ($locale !== 'tr') {
            $text = SiteLanguages::dictionary($locale)['credit'] ?? $text;
        }
        $url = $values['credit_url'];

        return ['text' => $text, 'url' => is_string($url) && preg_match(self::URL_PATTERN, $url) === 1 ? $url : null];
    }
}
