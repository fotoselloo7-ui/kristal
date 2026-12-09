<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\MediaAsset;
use App\Support\Site;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class KristalBlog
{
    public const SLUGS = [
        'endustriyel-soguk-oda-nedir', 'soguk-hava-deposu-kurulum-rehberi', 'endustriyel-sogutma-enerji-tasarrufu',
        'kontrollu-atmosfer-depolama-nedir', 'soklama-hizli-sogutma-farki', 'sogutma-kompresoru-secim-rehberi',
        'hava-sogutmali-kondenser-calisma-prensibi', 'soguk-zincir-sicaklik-yonetimi',
        'gida-uretiminde-endustriyel-sogutma', 'endustriyel-sogutma-bakim-rehberi',
    ];

    public static function articles(): array
    {
        return array_map(fn (string $slug) => json_decode(
            file_get_contents(__DIR__.'/kristal-blog/'.$slug.'.json'), true, flags: JSON_THROW_ON_ERROR,
        ), self::SLUGS);
    }

    private static function media(array $article): array
    {
        [$cover, $one, $two] = $article['visuals'];

        return [
            'cover' => $cover, 'first' => $one, 'second' => $two,
            'og' => [$article['slug'].'-og', $cover[1]],
            'thumbnail' => [$article['slug'].'-kart', $cover[1]],
        ];
    }

    public static function path(string $name): string
    {
        return 'site/images/blog/'.$name.'.webp';
    }

    public static function previewPosts(): array
    {
        $records = [];
        foreach (self::articles() as $order => $article) {
            $records[] = self::attributes($article, $order, 'published') + [
                'published_at' => '2026-12-09 00:00:00',
            ];
        }

        return $records;
    }

    public static function import(bool $publishDemo = false): int
    {
        if ($publishDemo && ! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo yayını yalnız yerel ve test ortamlarında kullanılabilir.');
        }
        $articles = self::articles();
        foreach ($articles as $article) {
            foreach (self::media($article) as [$name]) {
                if (! is_file(public_path(self::path($name)))) {
                    throw new RuntimeException('Blog görseli bulunamadı: '.$name);
                }
            }
        }

        return Cache::lock('kristal-blog-import', 180)->block(10, function () use ($articles, $publishDemo): int {
            return DB::transaction(function () use ($articles, $publishDemo): int {
                $byPath = Content::where('locale', 'tr')->whereIn('type', ['service', 'product', 'application', 'post'])
                    ->get()->keyBy(fn (Content $record) => Site::pathFor($record));
                $new = [];
                foreach ($articles as $order => $article) {
                    $path = '/blog/'.$article['slug'];
                    $existing = Content::where(['type' => 'post', 'locale' => 'tr'])
                        ->where('meta->bundle_slug', $article['slug'])->first() ?? $byPath->get($path);
                    if ($existing) {
                        $byPath->put($path, $existing);
                        continue;
                    }
                    $attributes = self::attributes($article, $order, $publishDemo ? 'published' : 'draft');
                    $media = self::media($article);
                    $attributes['meta']['library_cover'] = self::register($media['cover'])->id;
                    $attributes['meta']['og_media_id'] = self::register($media['og'])->id;
                    $attributes['meta']['blocks'][1]['media_id'] = self::register($media['first'])->id;
                    $attributes['meta']['blocks'][3]['media_id'] = self::register($media['second'])->id;
                    $attributes['meta']['thumbnail_media_id'] = self::register($media['thumbnail'])->id;
                    if ($publishDemo) {
                        $attributes['published_at'] = now()->subSeconds(count($articles) - $order);
                    }
                    $record = Content::create($attributes);
                    $byPath->put($path, $record);
                    $new[] = [$record, $article['related']];
                }
                foreach ($new as [$record, $paths]) {
                    $ids = collect($paths)->map(fn (string $path) => $byPath->get($path)?->id)->filter()->values()->all();
                    $record->update(['meta' => array_replace($record->meta, ['related' => $ids])]);
                }

                return count($new);
            });
        });
    }

    private static function attributes(array $article, int $order, string $status): array
    {
        $media = self::media($article);
        $blocks = array_map(fn (array $section) => [
            'heading' => $section[0], 'text' => $section[1], 'subsections' => $section[2] ?? [],
        ], $article['sections']);
        foreach ([1 => 'first', 3 => 'second'] as $index => $role) {
            [$name, $alt] = $media[$role];
            $blocks[$index]['illustration'] = self::path($name);
            $blocks[$index]['image_alt'] = $alt;
        }
        $rows = $article['table'];
        $heading = array_shift($rows);

        return [
            'type' => 'post', 'locale' => 'tr', 'slug' => $article['slug'], 'title' => $article['title'],
            'excerpt' => $article['summary'], 'body' => $article['intro'], 'status' => $status, 'sort_order' => $order,
            'cover_path' => self::path($media['cover'][0]),
            'meta' => [
                'bundle_slug' => $article['slug'], 'blog_category' => $article['category'], 'illustrative' => true,
                'alt' => $media['cover'][1], 'thumbnail' => self::path($media['thumbnail'][0]),
                'seo_title' => $article['seo_title'], 'seo_description' => $article['seo_description'],
                'canonical' => '/blog/'.$article['slug'], 'noindex' => false,
                'focus_keyword' => $article['focus'], 'secondary_keywords' => $article['secondary'], 'long_tail_keywords' => $article['long_tail'],
                'og_title' => $article['og_title'], 'og_description' => $article['og_description'],
                'og_image' => self::path($media['og'][0]), 'og_alt' => $media['og'][1],
                'blocks' => $blocks, 'editorial_links' => $article['related'],
                'faq' => array_map(fn (array $faq) => ['question' => $faq[0], 'answer' => $faq[1]], $article['faq']),
                'sources' => array_map(fn (array $source) => ['label' => $source[0], 'url' => $source[1]], $article['sources']),
                'comparison' => [
                    'header' => array_combine(['item','method','check'], $heading),
                    'rows' => array_map(fn (array $row) => array_combine(['item','method','check'], $row), $rows),
                ],
            ],
        ];
    }

    private static function register(array $image): MediaAsset
    {
        [$name, $alt] = $image;
        $path = 'cms/library/'.$name.'.webp';
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            $source = fopen(public_path(self::path($name)), 'rb');
            if ($source === false) {
                throw new RuntimeException('Medya dosyası açılamadı: '.$name);
            }
            try {
                if (! $disk->put($path, $source)) {
                    throw new RuntimeException('Medya dosyası kaydedilemedi: '.$name);
                }
            } finally {
                fclose($source);
            }
        }

        return MediaAsset::firstOrCreate(['file_path' => $path], ['title' => $alt, 'alt_text' => $alt]);
    }
}
