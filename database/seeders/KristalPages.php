<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\SiteSetting;
use App\Support\Site;
use Illuminate\Support\Facades\DB;

/**
 * Long-form copy for service, product and application pages. Each file in kristal-pages/ is
 * "key: value" header lines, intro paragraphs, "## " sections, "### " subsections,
 * "|a|b|c|" table rows and "? " questions followed by their answers.
 */
final class KristalPages
{
    private const SOURCES = [
        'tobb' => ['TOBB · Soğuk Depolamanın Temelleri', 'https://www.tobb.org.tr/Documents/yayinlar/2025/So%C4%9Fuk%20Depolaman%C4%B1n%20Temelleri.pdf'],
        'iskid' => ['İSKİD · Soğuk Oda Tesisi Tasarım Kılavuzu', 'https://iskid.org.tr/wp-content/uploads/2024/05/ISKID_SogukOdaTesisiTasarimKilavuzu_07.12.2023.pdf'],
        'danfoss' => ['Danfoss · Industrial Refrigeration Application Handbook', 'https://assets.danfoss.com/documents/latest/89440/AB137786416217en-000501.pdf'],
        'meb-bakim' => ['MEB · Soğutma sistemlerinde kontrol ve bakım', 'https://meslek.meb.gov.tr/upload/dersmateryali/pdf/TES2025OK1215.pdf'],
        'meb-kondenser' => ['MEB · Havalı kondenser modülü', 'https://megep.meb.gov.tr/mte_program_modul/moduller_pdf/Haval%C4%B1%20Kondenser.pdf'],
        'carbon' => ['The Carbon Trust · Refrigeration Guide', 'https://www.carbontrust.com/our-work-and-impact/guides-reports-and-tools/refrigeration-guide'],
        'doe' => ['ABD Enerji Bakanlığı · Industrial Refrigeration', 'https://betterbuildingssolutioncenter.energy.gov/better-plants/refrigeration'],
        'codex' => ['FAO / WHO Codex Alimentarius · Gıda hijyeninin genel ilkeleri', 'https://www.fao.org/4/y1579e/y1579e02.htm'],
        'fao' => ['FAO · Hasat sonrası taze ürün yönetimi', 'https://www.fao.org/4/y4358e/y4358e05.htm'],
        'tagem' => ['Tarım ve Orman Bakanlığı TAGEM · Kontrollü atmosfer modülleri', 'https://www.tarimorman.gov.tr/TAGEM/Belgeler/E_BULTEN/E-B%C3%BClten_%C5%9EUBAT%202022.pdf'],
    ];

    private const COLUMNS = ['item', 'method', 'check'];

    /** Source links that no longer resolve; removed from already imported articles. */
    private const DEAD_SOURCES = ['https://meslek.meb.gov.tr/upload/dersmateryali/pdf/TES2025OK1215.pdf'];

    public static function file(string $type, string $slug): string
    {
        return __DIR__.'/kristal-pages/'.$type.'--'.$slug.'.md';
    }

    /** In-content pictures reuse the representative blog artwork together with its description. */
    private static function image(string $name): array
    {
        static $alts;
        $alts ??= array_column(array_merge(...array_column(KristalBlog::articles(), 'visuals')), 1, 0);

        return ['path' => KristalBlog::path($name), 'alt' => $alts[$name]];
    }

    /** Fills empty "related content" selections from the bundled link paths. */
    public static function link(): void
    {
        $records = Content::where('locale', 'tr')->whereIn('type', ['service', 'product', 'application', 'post'])->get();
        $byPath = $records->keyBy(fn (Content $record) => Site::pathFor($record));
        foreach ($records as $record) {
            $meta = $record->meta ?? [];
            if (blank($meta['related'] ?? null) && filled($meta['editorial_links'] ?? null)) {
                $ids = collect($meta['editorial_links'])->map(fn (string $path) => $byPath->get($path)?->id)->filter()->values()->all();
                $record->update(['meta' => array_replace($meta, ['related' => $ids])]);
            }
        }
    }

    /** Adds the long-form copy to a bundled record; records without a file are returned unchanged. */
    public static function merge(array $record): array
    {
        $path = self::file($record['type'], $record['slug']);
        if (! is_file($path)) {
            return $record;
        }
        $page = self::parse(file_get_contents($path));
        $record['excerpt'] = $page['excerpt'];
        $record['body'] = $page['body'];
        $record['meta'] = array_replace($record['meta'], $page['meta']);

        return $record;
    }

    public static function parse(string $text): array
    {
        [$head, $copy] = array_pad(preg_split('/\n\h*\n/', str_replace("\r\n", "\n", trim($text)), 2), 2, '');
        $header = [];
        foreach (explode("\n", $head) as $line) {
            [$key, $value] = array_map('trim', explode(':', $line, 2));
            $header[$key] = $value;
        }
        $body = [];
        $blocks = [];
        $faq = [];
        $table = [];
        $mode = 'body';
        $buffer = '';
        $flush = function () use (&$body, &$blocks, &$faq, &$mode, &$buffer): void {
            $paragraph = trim($buffer);
            $buffer = '';
            if ($paragraph === '') {
                return;
            }
            $append = function (string &$target) use ($paragraph): void {
                $target = $target === '' ? $paragraph : $target."\n\n".$paragraph;
            };
            if ($mode === 'body') {
                $body[] = $paragraph;
            } elseif ($mode === 'block') {
                $append($blocks[count($blocks) - 1]['text']);
            } elseif ($mode === 'subsection') {
                $block = &$blocks[count($blocks) - 1];
                $append($block['subsections'][count($block['subsections']) - 1]['text']);
            } else {
                $append($faq[count($faq) - 1]['answer']);
            }
        };
        foreach (explode("\n", $copy) as $line) {
            $line = trim($line);
            if (str_starts_with($line, '## ')) {
                $flush();
                $blocks[] = ['heading' => substr($line, 3), 'text' => '', 'subsections' => []];
                $mode = 'block';
            } elseif (str_starts_with($line, '### ')) {
                $flush();
                $blocks[count($blocks) - 1]['subsections'][] = ['heading' => substr($line, 4), 'text' => ''];
                $mode = 'subsection';
            } elseif (str_starts_with($line, '? ')) {
                $flush();
                $faq[] = ['question' => substr($line, 2), 'answer' => ''];
                $mode = 'faq';
            } elseif (str_starts_with($line, '|')) {
                $flush();
                if ($blocks !== []) {
                    // The table is rendered where it was written: after the section text or after its subsections.
                    $blocks[count($blocks) - 1]['table'] ??= $mode === 'subsection' ? 'end' : 'text';
                }
                $table[] = array_combine(self::COLUMNS, array_map('trim', explode('|', trim($line, '|'))));
            } elseif ($line === '') {
                $flush();
            } else {
                $buffer .= ($buffer === '' ? '' : ' ').$line;
            }
        }
        $flush();
        $heading = array_shift($table);
        $illustration = self::image($header['image']);
        $position = min(1, count($blocks) - 1);
        $blocks[$position]['illustration'] = $illustration['path'];
        $blocks[$position]['image_alt'] = $illustration['alt'];

        return [
            'excerpt' => $header['excerpt'],
            'body' => implode("\n\n", $body),
            'meta' => array_filter([
                'seo_title' => $header['seo_title'],
                'seo_description' => $header['seo_description'],
                'focus_keyword' => $header['focus'],
                'secondary_keywords' => array_map('trim', explode(';', $header['secondary'])),
                'search_intent' => $header['intent'],
                'editorial_links' => preg_split('/\s+/', $header['related'], -1, PREG_SPLIT_NO_EMPTY),
                'sources' => array_map(fn (string $code) => ['label' => self::SOURCES[$code][0], 'url' => self::SOURCES[$code][1]],
                    preg_split('/\s+/', $header['sources'], -1, PREG_SPLIT_NO_EMPTY)),
                'blocks' => $blocks,
                'faq' => $faq,
                'comparison' => $heading ? ['header' => $heading, 'rows' => $table] : null,
                'og_image' => KristalBlog::path($header['og'].'-og'),
            ]),
        ];
    }

    private const ADDED_PRODUCTS = ['nemlendirme-uniteleri', 'soguk-oda-kontrolorleri', 'soguk-oda-kapilari', 'soguk-oda-raf-sistemleri', 'soguk-oda-led-aydinlatma'];

    /**
     * One-off catalogue split (14 December 2026): adds the products that did not exist yet and gives
     * doors their own page. Existing records keep everything that was changed in the panel.
     *
     * @return list<string> changed paths
     */
    public static function addProducts(): array
    {
        return DB::transaction(function (): array {
            $changed = [];
            $created = [];
            $starters = collect(KristalContent::records())->where('type', 'product')->keyBy('slug');
            foreach (self::ADDED_PRODUCTS as $slug) {
                $key = ['type' => 'product', 'locale' => 'tr', 'slug' => $slug];
                $record = Content::firstOrCreate($key, $starters[$slug]);
                if ($record->wasRecentlyCreated) {
                    $created[] = $record;
                    $changed[] = Site::pathFor($record);
                }
            }

            $panel = Content::where(['type' => 'product', 'locale' => 'tr', 'slug' => 'soguk-oda-panelleri'])->first();
            if ($panel) {
                $starter = $starters['soguk-oda-panelleri'];
                $meta = $panel->meta ?? [];
                if (($meta['subtitle'] ?? null) === 've Kapıları') {
                    $meta['subtitle'] = null;
                }
                if (($meta['seo_title'] ?? null) === 'Soğuk Oda Paneli ve Soğuk Oda Kapısı Seçimi') {
                    $meta['seo_title'] = $starter['meta']['seo_title'];
                    $meta['seo_description'] = $starter['meta']['seo_description'];
                }
                if ($panel->cover_path === 'site/images/panels.webp') {
                    $panel->cover_path = $starter['cover_path'];
                    $meta['alt'] = $starter['meta']['alt'];
                }
                if ((int) $panel->sort_order === 3) {
                    $panel->sort_order = $starter['sort_order'];
                }
                $panel->meta = $meta;
                if ($panel->isDirty()) {
                    $panel->save();
                    $changed[] = Site::pathFor($panel);
                }
            }

            $byPath = Content::where('locale', 'tr')->whereIn('type', ['service', 'product', 'application', 'post'])->get()
                ->keyBy(fn (Content $record) => Site::pathFor($record));
            foreach ($created as $record) {
                $ids = collect($record->meta['editorial_links'] ?? [])->map(fn (string $path) => $byPath->get($path)?->id)->filter()->values()->all();
                $record->update(['meta' => array_replace($record->meta, ['related' => $ids])]);
            }

            return $changed;
        });
    }

    /**
     * Customer request of 14 December 2026: a "Cihazlar" menu next to "Ürünler" and door types as
     * sub tabs of the door page. Text and pictures written in the panel are moved, never discarded.
     *
     * @return list<string> changes
     */
    public static function addSections(): array
    {
        return DB::transaction(function (): array {
            $changed = [];
            $starters = collect(KristalContent::records())->keyBy(fn (array $record) => $record['type'].'/'.$record['slug']);

            $category = Content::where(['type' => 'product-category', 'locale' => 'tr', 'slug' => 'sogutma-ekipmanlari'])->first();
            if ($category) {
                $meta = $category->meta ?? [];
                if (! array_key_exists('own_menu', $meta)) {
                    $starter = $starters['product-category/sogutma-ekipmanlari'];
                    $meta = array_replace($meta, ['own_menu' => true,
                        'seo_title' => $starter['meta']['seo_title'], 'seo_description' => $starter['meta']['seo_description']]);
                    $category->update(['title' => $category->title === 'Soğutma Ekipmanları' ? 'Cihazlar' : $category->title, 'meta' => $meta]);
                    $changed[] = 'Kategori: '.$category->title;
                }
                $menus = Content::where(['type' => 'menu', 'locale' => 'tr'])->get();
                $link = Site::pathFor($category);
                if (! $menus->contains(fn (Content $item) => ($item->meta['link'] ?? null) === $link)) {
                    $products = $menus->first(fn (Content $item) => ($item->meta['link'] ?? null) === '/urunler');
                    $order = $products?->sort_order ?? (int) $menus->max('sort_order') + 1;
                    $menus->where('sort_order', '>=', $order)->each(fn (Content $item) => $item->update(['sort_order' => $item->sort_order + 1]));
                    Content::create(array_replace($starters['menu/cihazlar'], ['sort_order' => $order]));
                    $changed[] = 'Menü: Cihazlar';
                }
            }

            $doors = Content::where(['type' => 'product', 'locale' => 'tr', 'slug' => 'soguk-oda-kapilari'])->first();
            if ($doors) {
                $created = [];
                foreach (['carpma-kapi', 'surgulu-kapi', 'flap-kapi'] as $slug) {
                    $record = Content::firstOrCreate(['type' => 'product', 'locale' => 'tr', 'slug' => $slug], $starters['product/'.$slug]);
                    if ($record->wasRecentlyCreated) {
                        $created[$slug] = $record;
                        $changed[] = Site::pathFor($record);
                    }
                }
                // The hinged door copy and photos written in the panel belong to the "Çarpma Kapı" tab.
                $source = $doors->meta ?? [];
                $hinged = collect($source['blocks'] ?? [])->first(fn (array $block) => str_starts_with($block['heading'] ?? '', 'Menteşeli'));
                if ($hinged && isset($created['carpma-kapi'])) {
                    $target = $created['carpma-kapi'];
                    $meta = array_replace($target->meta, [
                        'blocks' => $source['blocks'],
                        'gallery' => $source['gallery'] ?? [],
                        'cover_upload' => $source['cover_upload'] ?? null,
                    ]);
                    $target->update(['meta' => $meta]);
                    $page = $starters['product/soguk-oda-kapilari']['meta'];
                    $doors->update(['meta' => array_replace($source, [
                        'blocks' => $page['blocks'] ?? [], 'faq' => $page['faq'] ?? [], 'sources' => $page['sources'] ?? [],
                        'comparison' => $page['comparison'] ?? null, 'gallery' => [],
                    ])]);
                    $changed[] = 'Menteşeli kapı metni ve fotoğrafları: '.Site::pathFor($target);
                }
                foreach ($created as $record) {
                    $record->update(['meta' => array_replace($record->meta, ['related' => [$doors->id]])]);
                }
            }

            $statics = SiteSetting::where('key', 'seo_pages')->first();
            $values = $statics?->value ?? [];
            if (str_starts_with($values['/urunler']['seo_description'] ?? '', 'Soğutma grupları, soğutma kompresörleri')) {
                $values['/urunler'] = KristalContent::staticSeo()['/urunler'];
                $statics->value = $values;
                $statics->save();
                $changed[] = '/urunler arama açıklaması';
            }

            return $changed;
        });
    }

    /**
     * Writes the bundled copy onto existing records that still carry the untouched starter text.
     * Anything edited in the panel is left alone.
     *
     * @return array{updated:list<string>,kept:list<string>}
     */
    public static function import(): array
    {
        return DB::transaction(function (): array {
            $result = ['updated' => [], 'kept' => []];
            $records = Content::where('locale', 'tr')->whereIn('type', ['service', 'product', 'application', 'post'])->get();
            $byPath = $records->keyBy(fn (Content $record) => Site::pathFor($record));
            foreach (KristalContent::starterRecords() as $starter) {
                if (! is_file(self::file($starter['type'], $starter['slug']))) {
                    continue;
                }
                $record = $records->first(fn (Content $item) => $item->type === $starter['type'] && $item->slug === $starter['slug']);
                if (! $record) {
                    continue;
                }
                $path = Site::pathFor($record);
                $meta = $record->meta ?? [];
                if ($record->body !== $starter['body'] || filled($record->excerpt) || filled($meta['blocks'] ?? null)) {
                    $result['kept'][] = $path;
                    continue;
                }
                $page = self::merge($starter);
                $added = array_diff_key($page['meta'], array_filter($meta, fn ($value) => filled($value)));
                if (blank($meta['related'] ?? null)) {
                    $added['related'] = collect($page['meta']['editorial_links'] ?? [])
                        ->map(fn (string $link) => $byPath->get($link)?->id)->filter()->values()->all();
                }
                $record->update(['excerpt' => $page['excerpt'], 'body' => $page['body'], 'meta' => array_replace($meta, $added)]);
                $result['updated'][] = $path;
            }

            // Search fields that are still empty on corporate, category and static pages.
            foreach (KristalContent::recordSeo() as $key => [$title, $description]) {
                [$type, $slug] = explode('/', $key);
                $record = Content::where(['type' => $type, 'slug' => $slug, 'locale' => 'tr'])->first();
                $meta = $record?->meta ?? [];
                if ($record && blank($meta['seo_title'] ?? null) && blank($meta['seo_description'] ?? null)) {
                    $record->update(['meta' => array_replace($meta, ['seo_title' => $title, 'seo_description' => $description])]);
                    $result['updated'][] = Site::pathFor($record);
                }
            }
            $statics = SiteSetting::firstOrNew(['key' => 'seo_pages']);
            $values = $statics->value ?? [];
            $statics->value = $values + KristalContent::staticSeo();
            $statics->save();
            foreach ($records->where('type', 'post') as $post) {
                $sources = $post->meta['sources'] ?? [];
                $alive = array_values(array_filter($sources, fn (array $source) => ! in_array($source['url'] ?? '', self::DEAD_SOURCES, true)));
                if (count($alive) !== count($sources)) {
                    $post->update(['meta' => array_replace($post->meta, ['sources' => $alive])]);
                    $result['updated'][] = Site::pathFor($post);
                }
            }

            return $result;
        });
    }
}
