<?php

namespace App\Support;

use App\Models\Content;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** NetVera's own content checklist. It is not a Google ranking signal or score. */
final class SeoAudit
{
    public const WEIGHTS = ['error' => 4, 'warning' => 1];

    /** @return array{score:int,pages:int,issues:Collection<int,array{level:string,check:string,detail:string,record:?Content,path:string}>} */
    public static function run(?Site $site = null): array
    {
        $site ??= new Site;
        $issues = collect();
        $add = function (string $level, string $check, string $detail, string $path, ?Content $record = null) use ($issues): void {
            $issues->push(compact('level', 'check', 'detail', 'path', 'record'));
        };
        $statics = SiteSeo::staticValues($site->locale);
        $pages = $site->pages();
        $seen = ['title' => [], 'description' => [], 'canonical' => []];
        $linked = $site->content->flatMap(fn (Content $record) => [
            ...($record->meta['related'] ?? []),
        ])->map(fn ($id) => (int) $id)->flip();
        $linkedPaths = $site->content->flatMap(fn (Content $record) => [
            $record->meta['link'] ?? null, $record->meta['secondary_link'] ?? null, ...($record->meta['editorial_links'] ?? []),
        ])->filter()->flip();

        $drafts = Content::where('locale', $site->locale)->whereIn('type', ['service', 'product', 'application', 'post'])->get()
            ->mapWithKeys(fn (Content $record) => [Site::pathFor($record) => true]);

        foreach ($pages as $path => $record) {
            if (SiteSeo::emptyCollection($site, $path, $record)) {
                continue;
            }
            $meta = $record?->meta ?? $statics[$path] ?? [];
            $title = $meta['seo_title'] ?? null;
            $description = $meta['seo_description'] ?? null;
            if ($record && blank($record->title)) {
                $add('error', 'H1 hatası', 'Başlık boş olduğu için sayfada H1 oluşmuyor.', $path, $record);
            }
            if (blank($title)) {
                $add($record ? 'error' : 'warning', 'Eksik SEO başlığı', 'Sayfa başlığı otomatik üretiliyor.', $path, $record);
            }
            if (blank($description)) {
                $add($record ? 'error' : 'warning', 'Eksik meta açıklaması', 'Açıklama içerikten kısaltılarak üretiliyor.', $path, $record);
            }
            foreach (['title' => $title, 'description' => $description, 'canonical' => $meta['canonical'] ?? $path] as $field => $value) {
                if (blank($value)) {
                    continue;
                }
                $key = Str::lower(trim($value));
                if (isset($seen[$field][$key])) {
                    $add('error', 'Yinelenen '.['title' => 'SEO başlığı', 'description' => 'meta açıklaması', 'canonical' => 'canonical'][$field],
                        $seen[$field][$key].' ile aynı.', $path, $record);
                } else {
                    $seen[$field][$key] = $path;
                }
            }
            if (! $record) {
                continue;
            }
            if (($meta['noindex'] ?? false) && ($record->meta['featured'] ?? false)) {
                $add('warning', 'İndeksleme uyumsuzluğu', 'Ana sayfada gösterilen kayıt noindex.', $path, $record);
            }
            if ($record->cover() && blank($record->meta['alt'] ?? null) && blank($site->libraryAlt($record->meta['library_cover'] ?? null))) {
                $add('warning', 'Eksik ALT metni', 'Kapak görseli için açıklayıcı ALT girilmemiş.', $path, $record);
            }
            foreach ($record->meta['gallery'] ?? [] as $image) {
                if (blank($image['alt'] ?? null) && blank($site->libraryAlt($image['media_id'] ?? null))) {
                    $add('warning', 'Eksik ALT metni', 'Galeri görsellerinden birinde ALT yok.', $path, $record);
                    break;
                }
            }
            foreach ($record->meta['editorial_links'] ?? [] as $target) {
                if (! $pages->has($target)) {
                    $drafts->has($target)
                        ? $add('warning', 'Yayımlanmamış bağlantı hedefi', $target.' taslakta; sayfada gösterilmiyor.', $path, $record)
                        : $add('error', 'Bozuk iç bağlantı', $target.' bulunamadı.', $path, $record);
                }
            }
            if (in_array($record->type, ['service', 'product'], true)) {
                if (! $record->cover() && ! ($record->meta['library_cover'] ?? null)) {
                    $add('warning', 'Yapılandırılmış veri', 'Görsel olmadığı için JSON-LD image alanı boş.', $path, $record);
                }
                if ($record->editorialWordCount() < 250) {
                    $add('warning', 'Zayıf içerik', $record->editorialWordCount().' kelime.', $path, $record);
                }
            }
            if (in_array($record->type, ['service', 'product', 'post', 'application'], true)
                && ! $linked->has((int) $record->id) && ! $linkedPaths->has($path)) {
                $add('warning', 'Yetim içerik', 'Başka bir içerikten bağlamsal bağlantı almıyor.', $path, $record);
            }
        }
        foreach ($site->records('menu') as $item) {
            $target = explode('#', $item->meta['link'] ?? '/')[0];
            if (! $pages->has($target)) {
                $add('error', 'Bozuk iç bağlantı', 'Menü hedefi yayımda değil: '.$target, $target, $item);
            }
        }
        foreach (SiteLanguages::all() as $code => $language) {
            if ($code === 'tr' || ! SiteLanguages::published($code, $language)) {
                continue;
            }
            $translated = (new Site(locale: $code))->content->map(fn (Content $record) => (int) ($record->meta['translation_of'] ?? 0))->flip();
            foreach ($site->content->whereIn('type', SiteSeo::types()) as $record) {
                if (! $translated->has((int) $record->id)) {
                    $add('warning', 'Eksik çeviri', $language['name'].' çevirisi yok.', Site::pathFor($record), $record);
                }
            }
        }
        $penalty = $issues->sum(fn (array $issue) => self::WEIGHTS[$issue['level']]);

        return ['score' => max(0, 100 - (int) round($penalty * 100 / max(1, $pages->count() * 8))), 'pages' => $pages->count(), 'issues' => $issues];
    }
}
