<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Support\BrandAppearance;
use App\Support\Site;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use XMLWriter;

class SiteController
{
    public function home(): View
    {
        return self::homeView(new Site());
    }

    public static function homeView(Site $site): View
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $site->setting('title', 'Kristal Group'),
            'legalName' => $site->setting('company'),
            'url' => $site->link('/'),
            'logo' => $site->appearance->customImage('header_logo') ?? $site->asset(BrandAppearance::DEFAULT_IMAGES['header_logo']),
        ];
        if ($number = $site->setting('phone')) {
            $schema['telephone'] = $site->telephone($number);
        }

        return view('home', compact('site', 'schema'));
    }

    public function collection(Request $request): View
    {
        return self::collectionView(new Site(path: '/'.$request->path()), $request->route('kind'), $request->route('category'));
    }

    public static function collectionView(Site $site, string $type, ?string $category = null): View
    {
        [$slug, $title] = config("kristal.collections.{$type}");
        $items = $site->records($type);
        $categories = $site->records($type.'-category');
        $selected = null;
        if ($category !== null) {
            $selected = $categories->firstWhere('slug', $category);
            abort_if($selected === null, 404);
            $items = $items->filter(fn (Content $item) => ($item->meta['category'] ?? null) === $category);
        }

        return view('site.collection', [
            'site' => $site, 'items' => $items, 'categories' => $categories,
            'selected' => $selected, 'collectionName' => $title, 'collectionPath' => '/'.$slug,
            'title' => $selected?->title ?? $title, 'type' => $type,
        ]);
    }

    public function detail(Request $request, string $slug): View
    {
        $site = new Site(path: '/'.$request->path());
        $record = $site->record($request->route('kind'), $slug);
        abort_if($record === null, 404);

        return self::detailView($site, $record);
    }

    public function preview(Request $request, Content $content): View
    {
        abort_unless($request->user()?->can('update', $content), 403);
        abort_unless(array_key_exists($content->type, config('kristal.collections')), 404);

        return self::detailView(new Site(path: '/'.$request->path()), $content, true);
    }

    public static function detailView(Site $site, Content $record, bool $noindex = false): View
    {
        [$collectionSlug, $collectionName] = config("kristal.collections.{$record->type}");
        $meta = $record->meta ?? [];
        $related = $site->content->filter(fn (Content $item) => in_array($item->id, $meta['related'] ?? []) && array_key_exists($item->type, config('kristal.collections')));
        $cover = $site->cover($record);
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => match ($record->type) {
                'post' => 'Article', 'product' => 'Product', 'service' => 'Service', default => 'WebPage',
            },
            'name' => $record->label(),
            'description' => $meta['seo_description'] ?? $record->excerpt ?? $record->body,
            'url' => $site->link($site->path),
        ];
        if ($cover !== null) {
            $schema['image'] = $cover;
        }

        return view('site.detail', [
            'site' => $site, 'record' => $record, 'related' => $related, 'noindex' => $noindex, 'schema' => $schema,
            'title' => $meta['seo_title'] ?? $record->label(), 'description' => $schema['description'],
            'ogImage' => $site->media($meta['og_image'] ?? null) ?? $cover,
            'ogType' => $record->type === 'post' ? 'article' : 'website',
            'collectionName' => $collectionName, 'collectionPath' => '/'.$collectionSlug,
        ]);
    }

    public function contact(Request $request): View
    {
        return self::contactView(new Site(path: '/'.$request->path()));
    }

    public static function contactView(Site $site): View
    {
        return view('site.contact', [
            'site' => $site,
            'title' => $site->path === '/teklif' ? 'Teklif Al' : 'İletişim',
            'quote' => $site->path === '/teklif',
            'description' => $site->path === '/teklif' ? 'Soğutma projeniz için teklif isteyin.' : 'Kristal Group ile iletişime geçin.',
        ]);
    }

    public static function directoryView(Site $site): View
    {
        return view('site.directory', ['site' => $site, 'title' => 'Site Haritası']);
    }

    public function directory(): View
    {
        return self::directoryView(new Site(path: '/site-haritasi'));
    }

    public function sitemap(): Response
    {
        $site = new Site();
        $paths = collect(['/', '/iletisim', '/teklif', '/site-haritasi']);
        foreach (config('kristal.collections') as $type => [$slug]) {
            if ($site->records($type)->isNotEmpty()) {
                $paths->push('/'.$slug);
            }
        }
        foreach ($site->content as $record) {
            if (array_key_exists($record->type, config('kristal.collections')) || str_ends_with($record->type, '-category')) {
                $paths->push($site->recordPath($record));
            }
        }

        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        foreach ($paths->unique() as $path) {
            $xml->startElement('url');
            $xml->writeElement('loc', $site->link($path));
            $xml->endElement();
        }
        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin/\nDisallow: /onizleme/\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
