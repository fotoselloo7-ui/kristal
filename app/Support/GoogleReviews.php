<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Reads reviews through the official Places API (New). Review content is never stored or cached:
 * Google's policy only allows keeping the Place ID. Only call counters and error state are saved.
 */
final class GoogleReviews
{
    public const KEY = 'reviews';

    public const STATUS_KEY = 'reviews_status';

    public const SORTS = ['relevance' => 'Google ilgi düzeyi (varsayılan)', 'newest' => 'Dönen yorumlar içinde en yeni'];

    public const SOURCES = ['manual' => 'Panelde eklediğim müşteri yorumları', 'google' => 'Google yorumları (API)'];

    public static function defaults(): array
    {
        return [
            'source' => 'manual', 'manual_count' => 6,
            'enabled' => false, 'show_home' => true, 'count' => 3, 'ratings' => [1, 2, 3, 4, 5],
            'sort' => 'relevance', 'daily_limit' => 200,
        ];
    }

    public static function settings(bool $offline = false): array
    {
        $saved = $offline ? [] : (SiteSetting::where('key', self::KEY)->value('value') ?? []);
        $settings = array_replace(self::defaults(), array_intersect_key($saved, self::defaults()));
        $settings['source'] = isset(self::SOURCES[$settings['source']]) ? $settings['source'] : 'manual';
        $settings['manual_count'] = min(12, max(1, (int) $settings['manual_count']));
        $settings['count'] = min(5, max(1, (int) $settings['count']));
        $settings['ratings'] = array_values(array_intersect([1, 2, 3, 4, 5], array_map('intval', (array) $settings['ratings']))) ?: [1, 2, 3, 4, 5];
        $settings['sort'] = isset(self::SORTS[$settings['sort']]) ? $settings['sort'] : 'relevance';
        $settings['daily_limit'] = min(5000, max(1, (int) $settings['daily_limit']));

        return $settings;
    }

    public static function status(): array
    {
        return SiteSetting::where('key', self::STATUS_KEY)->value('value') ?? [];
    }

    public static function ready(): bool
    {
        return self::settings()['enabled'] && filled(config('kristal.google_places_key')) && MapSettings::current()['place_id'] !== null;
    }

    /** Returns null when reviews are unavailable; callers then show the Google Maps link only. */
    public static function fetch(string $locale = 'tr'): ?array
    {
        if (! self::ready() || ! self::reserveCall()) {
            return null;
        }
        $settings = self::settings();
        try {
            $response = Http::withHeaders([
                'X-Goog-Api-Key' => (string) config('kristal.google_places_key'),
                'X-Goog-FieldMask' => 'id,displayName,rating,userRatingCount,googleMapsUri,reviews',
            ])->timeout(6)->get('https://places.googleapis.com/v1/places/'.MapSettings::current()['place_id'], ['languageCode' => $locale]);
            if (! $response->successful()) {
                self::remember(['last_error' => 'HTTP '.$response->status().' '.($response->json('error.status') ?? ''), 'last_error_at' => now()->toIso8601String()]);

                return null;
            }
            $place = $response->json();
        } catch (Throwable $failure) {
            self::remember(['last_error' => class_basename($failure), 'last_error_at' => now()->toIso8601String()]);

            return null;
        }
        self::remember(['last_success_at' => now()->toIso8601String(), 'last_error' => null, 'last_error_at' => null]);

        $reviews = collect($place['reviews'] ?? [])->filter(fn ($review) => is_array($review)
            && in_array((int) ($review['rating'] ?? 0), $settings['ratings'], true));
        if ($settings['sort'] === 'newest') {
            $reviews = $reviews->sortByDesc(fn (array $review) => $review['publishTime'] ?? '');
        }
        $url = fn (mixed $value): ?string => is_string($value) && str_starts_with($value, 'https://') ? $value : null;

        return [
            'name' => $place['displayName']['text'] ?? null,
            'rating' => isset($place['rating']) ? (float) $place['rating'] : null,
            'count' => isset($place['userRatingCount']) ? (int) $place['userRatingCount'] : null,
            'url' => $url($place['googleMapsUri'] ?? null) ?? MapSettings::current()['business_url'],
            'ratings' => $settings['ratings'],
            'sort' => $settings['sort'],
            'reviews' => $reviews->take($settings['count'])->values()->map(function (array $review) use ($url): array {
                $shown = $review['text']['text'] ?? null;
                $original = $review['originalText']['text'] ?? null;

                return [
                    'author' => $review['authorAttribution']['displayName'] ?? null,
                    'author_url' => $url($review['authorAttribution']['uri'] ?? null),
                    'photo' => $url($review['authorAttribution']['photoUri'] ?? null),
                    'rating' => (int) $review['rating'],
                    'date' => $review['relativePublishTimeDescription']
                        ?? (isset($review['publishTime']) ? Carbon::parse($review['publishTime'])->format('d.m.Y') : null),
                    'text' => $shown ?? $original,
                    'original' => $original !== null && $shown !== null && $original !== $shown ? $original : null,
                    'url' => $url($review['googleMapsUri'] ?? null),
                ];
            })->all(),
        ];
    }

    private static function reserveCall(): bool
    {
        return DB::transaction(function (): bool {
            $row = SiteSetting::firstOrCreate(['key' => self::STATUS_KEY], ['value' => []]);
            $row = SiteSetting::whereKey($row->id)->lockForUpdate()->firstOrFail();
            $value = $row->value ?? [];
            $today = now()->toDateString();
            $calls = ($value['day'] ?? null) === $today ? (int) ($value['calls'] ?? 0) : 0;
            if ($calls >= self::settings()['daily_limit']) {
                return false;
            }
            $row->value = array_replace($value, ['day' => $today, 'calls' => $calls + 1]);
            $row->saveQuietly();

            return true;
        });
    }

    private static function remember(array $changes): void
    {
        $row = SiteSetting::firstOrCreate(['key' => self::STATUS_KEY], ['value' => []]);
        $row->value = array_replace($row->value ?? [], $changes);
        $row->saveQuietly();
    }
}
