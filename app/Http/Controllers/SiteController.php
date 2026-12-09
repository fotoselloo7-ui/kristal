<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Support\BrandAppearance;
use App\Support\Site;
use App\Support\SiteLanguages;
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
            'url' => $site->seoLink('/'),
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
        [$slug] = config("kristal.collections.{$type}");
        $collectionName = $site->text('collection_'.$type);
        $items = $type === 'post' ? $site->latestPosts() : $site->records($type);
        $categories = $site->records($type.'-category');
        $selected = null;
        if ($category !== null) {
            $selected = $categories->firstWhere('slug', $category);
            abort_if($selected === null, 404);
            $items = $items->filter(fn (Content $item) => ($item->meta['category'] ?? null) === $category);
        }
        $title = $selected?->title ?? $collectionName;
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'url' => $site->seoLink($site->path),
        ];

        return view('site.collection', [
            'site' => $site, 'items' => $items, 'categories' => $categories,
            'selected' => $selected, 'collectionName' => $collectionName, 'collectionPath' => '/'.$slug,
            'title' => $title, 'type' => $type, 'seoRecord' => $selected, 'schema' => $schema,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title, $selected ? [$collectionName, '/'.$slug] : null),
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
                if ($definition = Content::where('type', 'section')->where('locale', $content->locale)->where('slug', $container)->first()) {
                    $overlays[] = $definition;
                }
            }
            $view = self::homeView(new Site(overlays: $overlays, locale: $content->locale))->with([
                'noindex' => true, 'previewSlide' => $content->type === 'slide' ? $content->slug : null,
            ]);
        } elseif (in_array($content->type, ['service-category', 'product-category'], true)) {
            $view = self::collectionView(new Site(path: Site::pathFor($content), overlays: [$content], locale: $content->locale), explode('-', $content->type)[0], $content->slug)
                ->with('noindex', true);
        } else {
            abort_unless(array_key_exists($content->type, config('kristal.collections')), 404);
            $view = self::detailView(new Site(path: Site::pathFor($content), locale: $content->locale), $content, true);
        }

        return response($view)->header('Cache-Control', 'private, no-store');
    }

    public static function detailView(Site $site, Content $record, bool $noindex = false): View
    {
        [$collectionSlug] = config("kristal.collections.{$record->type}");
        $collectionName = $site->text('collection_'.$record->type);
        $meta = $record->meta ?? [];
        $related = $site->content->filter(fn (Content $item) => in_array($item->id, $meta['related'] ?? []) && array_key_exists($item->type, config('kristal.collections')));
        $cover = $site->cover($record);
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => match ($record->type) {
                'post' => 'BlogPosting', 'product' => 'Product', 'service' => 'Service', default => 'WebPage',
            },
            'name' => $record->label(),
            'description' => $meta['seo_description'] ?? $record->excerpt ?? $record->body,
            'url' => $site->seoLink($site->path),
        ];
        if ($cover !== null) {
            $schema['image'] = $cover;
        }
        $relatedServices = collect();
        if ($record->type === 'post') {
            $headingUrl = $site->seoLink($site->path, canonical: true);
            $schema += array_filter([
                'headline' => $record->label(),
                'mainEntityOfPage' => $headingUrl,
                'inLanguage' => $site->locale,
                'datePublished' => $record->publicationDate()?->toIso8601String(),
                'dateModified' => $record->updated_at?->toIso8601String(),
                'author' => filled($meta['author'] ?? null) ? ['@type' => 'Person', 'name' => $meta['author']] : null,
            ]);
            $schema['url'] = $headingUrl;
            $relatedServices = $related->where('type', 'service');
            $selectedPosts = $related->where('type', 'post')->where('id', '!=', $record->id);
            $related = $selectedPosts->concat($site->latestPosts()->filter(fn (Content $post) =>
                $post->id !== $record->id && $post->slug !== $record->slug
                && ($post->meta['blog_category'] ?? null) === ($meta['blog_category'] ?? null)))
                ->unique('slug')->take(3);
        }

        return view('site.detail', [
            'site' => $site, 'record' => $record, 'related' => $related, 'relatedServices' => $relatedServices, 'noindex' => $noindex, 'schema' => $schema,
            'title' => $record->label(), 'description' => $schema['description'],
            'seoRecord' => $record, 'ogImage' => $cover,
            'ogType' => $record->type === 'post' ? 'article' : 'website',
            'collectionName' => $collectionName, 'collectionPath' => '/'.$collectionSlug,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $record->label(), [$collectionName, '/'.$collectionSlug]),
        ]);
    }

    public function contact(Request $request): View
    {
        return self::contactView(new Site(path: '/'.$request->path()));
    }

    public static function contactView(Site $site): View
    {
        $quote = $site->path === '/teklif';
        $title = $site->text($quote ? 'quote_title' : 'search_contact');
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $quote ? 'WebPage' : 'ContactPage',
            'name' => $title,
            'url' => $site->seoLink($site->path),
        ];

        return view($quote ? 'site.quote' : 'site.contact', [
            'site' => $site, 'title' => $title, 'quote' => $quote, 'schema' => $schema,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title),
            'description' => $site->text($quote ? 'quote_description' : 'contact_intro'),
        ]);
    }

    public static function directoryView(Site $site): View
    {
        $title = $site->text('search_map');

        return view('site.directory', [
            'site' => $site, 'title' => $title,
            'schema' => ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $title, 'url' => $site->seoLink($site->path)],
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title),
        ]);
    }

    public function directory(): View
    {
        return self::directoryView(new Site(path: '/site-haritasi'));
    }

    public function sitemap(): Response
    {
        $xml = new XMLWriter();
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElementNs(null, 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $xml->writeAttribute('xmlns:xhtml', 'http://www.w3.org/1999/xhtml');
        $languages = SiteLanguages::all();
        $sites = $seo = [];
        foreach ($languages as $locale => $language) {
            if (! SiteLanguages::published($locale, $language)) {
                continue;
            }
            $sites[$locale] = new Site(locale: $locale, languages: $languages);
            $seo[$locale] = SiteSeo::staticValues($locale);
        }
        foreach ($sites as $locale => $site) {
            foreach ($site->pages() as $path => $record) {
                if (! SiteSeo::emptyCollection($site, $path, $record) && SiteSeo::indexable($path, $locale, $record, $seo[$locale])) {
                    $xml->startElement('url');
                    $xml->writeElement('loc', $site->seoLink($path));
                    if (count($sites) > 1) {
                        $alternates = $site->languageLinks($record, indexedOnly: true, pagePath: $path, sites: $sites, seo: $seo);
                        if (count($alternates) > 1 && isset($alternates['tr'])) {
                            $alternates['x-default'] = $alternates['tr'];
                        }
                        foreach (count($alternates) > 1 ? $alternates : [] as $code => $alternate) {
                            $xml->startElement('xhtml:link');
                            $xml->writeAttribute('rel', 'alternate');
                            $xml->writeAttribute('hreflang', $code);
                            $xml->writeAttribute('href', $alternate['href']);
                            $xml->endElement();
                        }
                    }
                    $xml->endElement();
                }
            }
        }
        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $sitemap = app()->isProduction() ? rtrim((string) config('app.url'), '/').'/sitemap.xml' : url('/sitemap.xml');

        return response("User-agent: *\nDisallow: /admin/\nDisallow: /onizleme/\nDisallow: /kurulum\nSitemap: ".$sitemap."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
