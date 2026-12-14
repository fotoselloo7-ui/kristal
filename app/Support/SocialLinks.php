<?php

namespace App\Support;

use App\Models\SiteSetting;

/** The company's social media accounts, edited in the panel. Only filled and well-formed addresses are shown. */
final class SocialLinks
{
    public const KEY = 'social';

    public const NETWORKS = [
        'instagram' => ['Instagram', 'instagram\.com'],
        'facebook' => ['Facebook', 'facebook\.com'],
        'youtube' => ['YouTube', 'youtube\.com'],
        'linkedin' => ['LinkedIn', 'linkedin\.com'],
        'x' => ['X', '(?:x|twitter)\.com'],
        'tiktok' => ['TikTok', 'tiktok\.com'],
    ];

    public static function pattern(string $network): string
    {
        return '~^https://(?:www\.|tr\.)?'.self::NETWORKS[$network][1].'/[^\s"\'<>]+$~D';
    }

    public static function defaults(): array
    {
        return array_replace(array_fill_keys(array_keys(self::NETWORKS), null), [
            'instagram' => 'https://www.instagram.com/kristalgroups',
        ]);
    }

    /** Saved addresses over the defaults; a cleared field stays cleared. */
    public static function values(bool $offline = false): array
    {
        $saved = $offline ? [] : (SiteSetting::where('key', self::KEY)->value('value') ?? []);

        return array_replace(self::defaults(), array_intersect_key($saved, self::defaults()));
    }

    public static function current(bool $offline = false): array
    {
        $links = [];
        foreach (self::values($offline) as $network => $url) {
            if (is_string($url) && preg_match(self::pattern($network), $url) === 1) {
                $links[] = ['network' => $network, 'label' => self::NETWORKS[$network][0], 'url' => $url];
            }
        }

        return $links;
    }
}
