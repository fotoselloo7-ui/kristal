<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\SiteSetting;
use App\Support\SiteLanguages;
use App\Support\SiteSeo;
use Illuminate\Support\Facades\DB;

/**
 * Builds the other-language copies of the published Turkish records from a translation memory.
 *
 * kristal-i18n/source.txt numbers every Turkish sentence; kristal-i18n/{xx}/*.txt holds the same numbers
 * translated. A record is created only when every sentence of it is known, and an existing record is never
 * touched, so edits made in the panel stay as they are.
 */
final class KristalTranslations
{
    public const LOCALES = ['en', 'de', 'ru', 'ar'];

    /** Meta fields that hold visitor-facing text. Everything else (links, images, icons) is copied as it is. */
    private const META_TEXT = ['subtitle', 'alt', 'seo_title', 'seo_description', 'blocks', 'faq', 'comparison', 'blog_category',
        'gallery', 'kicker', 'button', 'accent', 'secondary_button'];

    private const NESTED_TEXT = ['heading', 'text', 'image_alt', 'question', 'answer', 'item', 'method', 'check', 'label', 'alt'];

    /** Source names stay in their own language; table is a layout flag. */
    private const UNTOUCHED = ['sources', 'table'];

    /** Turkish search wording: the translated SEO title and description take its place. */
    private const DROPPED = ['og_title', 'og_description', 'og_alt', 'focus_keyword', 'secondary_keywords', 'long_tail_keywords'];

    /** @return array{created: array<string,int>, kept: array<string,int>, missing: list<string>} */
    public static function import(bool $enable = false): array
    {
        $result = ['created' => [], 'kept' => [], 'missing' => []];
        $originals = Content::query()->where('locale', 'tr')->where('status', 'published')->orderBy('id')->get();
        $identity = SiteSetting::where('key', 'identity')->value('value') ?? [];

        DB::transaction(function () use ($originals, $identity, $enable, &$result): void {
            foreach (self::LOCALES as $locale) {
                $memory = self::memory($locale);
                $result['created'][$locale] = $result['kept'][$locale] = 0;
                $existing = Content::query()->where('locale', $locale)->get(['type', 'slug', 'meta']);

                foreach ($originals as $original) {
                    if ($existing->contains(fn (Content $copy) => $copy->type === $original->type && ($copy->slug === $original->slug
                        || (int) ($copy->meta['translation_of'] ?? 0) === $original->id))) {
                        $result['kept'][$locale]++;

                        continue;
                    }
                    $copy = self::translate($original, $memory);
                    if ($copy === null) {
                        $result['missing'][] = $locale.' '.$original->type.'/'.$original->slug;

                        continue;
                    }
                    Content::create(['locale' => $locale] + $copy);
                    $result['created'][$locale]++;
                }

                self::relate($locale);
                if ($enable) {
                    self::searchTexts($locale, $memory);
                    self::enable($locale, self::line((string) ($identity['description'] ?? ''), $memory));
                }
            }
        });

        return $result;
    }

    /** Related links that still point to Turkish records move to the copy in this language. */
    private static function relate(string $locale): void
    {
        $turkish = Content::query()->where('locale', 'tr')->pluck('id')->flip();
        $copies = Content::query()->where('locale', $locale)->get();
        $ids = $copies->filter(fn (Content $copy) => filled($copy->meta['translation_of'] ?? null))
            ->mapWithKeys(fn (Content $copy) => [(int) $copy->meta['translation_of'] => $copy->id]);

        foreach ($copies as $copy) {
            $related = $copy->meta['related'] ?? [];
            // A link whose copy does not exist yet keeps the Turkish number, so a later run can move it.
            $moved = array_map(fn ($id) => isset($turkish[(int) $id]) ? ($ids[(int) $id] ?? $id) : $id, $related);
            if ($moved !== $related) {
                $copy->update(['meta' => array_replace($copy->meta, ['related' => $moved])]);
            }
        }
    }

    /** Titles and descriptions of the pages that are not content records; panel entries are kept. */
    private static function searchTexts(string $locale, array $memory): void
    {
        $row = SiteSetting::firstOrCreate(['key' => SiteSeo::settingKey($locale)], ['value' => []]);
        $values = $row->value ?? [];
        foreach (SiteSeo::staticValues('tr') ?: SiteSeo::staticSeo() as $path => $turkish) {
            $title = self::line((string) ($turkish['seo_title'] ?? ''), $memory);
            $description = self::line((string) ($turkish['seo_description'] ?? ''), $memory);
            if (empty($values[$path]) && filled($title) && filled($description)) {
                $values[$path] = ['seo_title' => $title, 'seo_description' => $description];
            }
        }
        $row->update(['value' => $values]);
    }

    /** @return array<string,string> Turkish sentence => translation */
    public static function memory(string $locale): array
    {
        $root = __DIR__.'/kristal-i18n';
        $source = self::numbered($root.'/source.txt', "\t");
        $memory = [];
        foreach (glob($root.'/'.$locale.'/*.txt') ?: [] as $file) {
            foreach (self::numbered($file, '|') as $number => $translation) {
                if (isset($source[$number]) && trim($translation) !== '') {
                    $memory[$source[$number]] = $translation;
                }
            }
        }

        return $memory;
    }

    /** @return array<int,string> */
    private static function numbered(string $file, string $separator): array
    {
        $lines = [];
        foreach (preg_split('/\R/u', (string) file_get_contents($file)) as $line) {
            [$number, $text] = array_pad(explode($separator, $line, 2), 2, null);
            if ($text !== null && ctype_digit($number)) {
                $lines[(int) $number] = $text;
            }
        }

        return $lines;
    }

    /** Null when any sentence of the record has no translation. */
    private static function translate(Content $original, array $memory): ?array
    {
        $complete = true;
        $walk = function (mixed $value, string $key) use (&$walk, &$complete, $memory): mixed {
            if (is_string($value)) {
                if (! in_array($key, ['title', 'excerpt', 'body', ...self::META_TEXT, ...self::NESTED_TEXT], true)) {
                    return $value;
                }
                $translated = self::line($value, $memory);
                $complete = $complete && $translated !== null;

                return $translated ?? $value;
            }
            if (! is_array($value)) {
                return $value;
            }
            foreach ($value as $name => $child) {
                if (! in_array($name, self::UNTOUCHED, true)) {
                    $value[$name] = $walk($child, is_int($name) ? $key : $name);
                }
            }

            return $value;
        };

        $meta = array_diff_key($original->meta ?? [], array_flip(self::DROPPED));
        foreach (array_intersect(array_keys($meta), self::META_TEXT) as $name) {
            $meta[$name] = $walk($meta[$name], $name);
        }
        $copy = [
            'type' => $original->type, 'slug' => $original->slug,
            'title' => $walk($original->title, 'title'),
            'excerpt' => $walk($original->excerpt, 'excerpt'),
            'body' => $walk($original->body, 'body'),
            'cover_path' => $original->cover_path, 'meta' => ['translation_of' => $original->id] + $meta,
            'status' => 'published', 'sort_order' => $original->sort_order, 'published_at' => $original->published_at,
        ];

        return $complete ? $copy : null;
    }

    /** Translates line by line, keeping blank lines and line breaks. */
    private static function line(string $value, array $memory): ?string
    {
        $lines = explode("\n", $value);
        foreach ($lines as $index => $line) {
            $sentence = preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', $line);
            if ($sentence === '') {
                continue;
            }
            if (! isset($memory[$sentence])) {
                return null;
            }
            $lines[$index] = $memory[$sentence].(str_ends_with($line, "\r") ? "\r" : '');
        }

        return implode("\n", $lines);
    }

    /** Opens the language; a description already typed in the panel is kept. */
    private static function enable(string $locale, ?string $description): void
    {
        $row = SiteSetting::firstOrCreate(['key' => SiteLanguages::SETTING], ['value' => []]);
        $values = $row->value ?? [];
        $language = SiteLanguages::combine($values)[$locale];
        $language['enabled'] = true;
        $language['forms'] = true;
        if (blank($language['description'] ?? null) && filled($description)) {
            $language['description'] = $description;
        }
        $values[$locale] = $language;
        $row->update(['value' => $values]);
    }
}
