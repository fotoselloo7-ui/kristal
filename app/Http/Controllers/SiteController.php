<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Support\BrandAppearance;
use App\Support\Site;
use App\Support\SiteSeo;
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
        $title = $selected?->title ?? $title;
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'url' => $site->link($site->path),
        ];

        return view('site.collection', [
            'site' => $site, 'items' => $items, 'categories' => $categories,
            'selected' => $selected, 'collectionName' => $title, 'collectionPath' => '/'.$slug,
            'title' => $title, 'type' => $type, 'seoRecord' => $selected, 'schema' => $schema,
        ]);
    }

    public function detail(Request $request, string $slug): View
    {
        $site = new Site(path: '/'.$request->path());
        $record = $site->record($request->route('kind'), $slug);
        abort_if($record === null, 404);

        return self::detailView($site, $record);
    }

    public function preview(Request $request, Content $content): Response
    {
        abort_unless($request->user()?->can('update', $content), 403);
        if (in_array($content->type, ['section', 'slide', 'benefit'], true)) {
            $overlays = [$content];
            if ($content->type !== 'section') {
                $container = $content->type === 'slide' ? 'hero' : ($content->meta['placement'] ?? 'benefits');
                if ($definition = Content::where('type', 'section')->where('locale', 'tr')->where('slug', $container)->first()) {
                    $overlays[] = $definition;
                }
            }
            $view = self::homeView(new Site(overlays: $overlays))->with([
                'noindex' => true, 'previewSlide' => $content->type === 'slide' ? $content->slug : null,
            ]);
        } elseif (in_array($content->type, ['service-category', 'product-category'], true)) {
            $view = self::collectionView(new Site(path: Site::pathFor($content), overlays: [$content]), explode('-', $content->type)[0], $content->slug)
                ->with('noindex', true);
        } else {
            abort_unless(array_key_exists($content->type, config('kristal.collections')), 404);
            $view = self::detailView(new Site(path: Site::pathFor($content)), $content, true);
        }

        return response($view)->header('Cache-Control', 'private, no-store');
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
            'title' => $record->label(), 'description' => $schema['description'],
            'seoRecord' => $record, 'ogImage' => $cover,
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
        $quote = $site->path === '/teklif';
        $title = $quote ? 'Teklif Al' : 'İletişim';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $quote ? 'WebPage' : 'ContactPage',
            'name' => $title,
            'url' => $site->link($site->path),
        ];

        return view('site.contact', [
            'site' => $site, 'title' => $title, 'quote' => $quote, 'schema' => $schema,
            'description' => $quote ? 'Soğutma projeniz için teklif isteyin.' : 'Kristal Group ile iletişime geçin.',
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
        $pages = collect(['/' => null, '/iletisim' => null, '/teklif' => null, '/site-haritasi' => null]);
        foreach (config('kristal.collections') as $type => [$slug]) {
            if ($site->records($type)->isNotEmpty()) {
                $pages->put('/'.$slug, null);
            }
        }
        foreach ($site->content as $record) {
            if (in_array($record->type, SiteSeo::types(), true)) {
                $pages->put($site->recordPath($record), $record);
            }
        }

        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $staticSeo = SiteSeo::staticValues();
        foreach ($pages as $path => $record) {
            $metadata = $record?->meta ?? $staticSeo[$path] ?? [];
            if (! empty($metadata['noindex']) || (SiteSeo::validCanonical($metadata['canonical'] ?? null) && $metadata['canonical'] !== $path)) {
                continue;
            }
            $xml->startElement('url');
            $xml->writeElement('loc', $site->link($path));
            $xml->endElement();
        }
        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin/\nDisallow: /onizleme/\nDisallow: /kurulum\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
