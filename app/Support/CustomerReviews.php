<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Customer comments typed in by an administrator. They are the company's own testimonials:
 * never labelled as Google reviews, never exported to the static preview and never marked up as ratings.
 */
final class CustomerReviews
{
    public const KEY = 'reviews_manual';

    public const LIMIT = 30;

    public static function all(): array
    {
        return array_values(array_filter((array) (SiteSetting::where('key', self::KEY)->value('value')['items'] ?? []), 'is_array'));
    }

    /** Stored profile photos; only files written by the panel upload count. */
    public static function photos(): array
    {
        return array_values(array_filter(array_map(self::photo(...), self::all())));
    }

    private static function photo(array $item): ?string
    {
        $path = $item['photo'] ?? null;

        return is_string($path) && preg_match('~^cms/reviews/[0-9A-Za-z]+\.webp$~D', $path) ? $path : null;
    }

    /** Only entries that are switched on and confirmed as a real, permitted customer comment. */
    public static function published(int $limit): array
    {
        return collect(self::all())
            ->filter(fn (array $item) => ($item['published'] ?? false) && ($item['confirmed'] ?? false)
                && filled($item['author'] ?? null) && filled($item['text'] ?? null))
            ->take(max(1, $limit))
            ->map(fn (array $item) => [
                'author' => (string) $item['author'],
                'role' => filled($item['role'] ?? null) ? (string) $item['role'] : null,
                'rating' => filled($item['rating'] ?? null) ? min(5, max(1, (int) $item['rating'])) : null,
                'text' => (string) $item['text'],
                'photo' => self::photo($item),
            ])->values()->all();
    }
}
