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
            '@graph' => [
                self::organization($site),
                [
                    '@type' => 'WebSite', '@id' => $site->seoLink('/').'#website', 'url' => $site->seoLink('/'),
                    'name' => $site->setting('title', 'Kristal Group'), 'inLanguage' => $site->locale,
                    'publisher' => ['@id' => $site->seoLink('/').'#organization'],
                ],
            ],
        ];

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
        $sections = $type === 'product' ? $site->ownSections() : collect();
        $ownSelected = $selected && $sections->contains(fn (Content $section) => $section->slug === $selected->slug);
        if ($type === 'product') {
            // Sub tabs are reached through their parent; devices have their own menu section.
            $items = $selected ? $items->filter(fn (Content $item) => ! $site->parentProduct($item))->values() : $site->catalogue();
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'url' => $site->seoLink($site->path),
        ];
        if ($type === 'post' && $items->isNotEmpty()) {
            $schema['publisher'] = self::publisher($site);
            $schema['mainEntity'] = ['@type' => 'ItemList', 'itemListElement' => $items->values()->map(
                fn (Content $item, int $index) => [
                    '@type' => 'ListItem', 'position' => $index + 1, 'name' => $item->label(),
                    'url' => $site->seoLink($site->recordPath($item)),
                ])->all()];
        }

        return view('site.collection', [
            'site' => $site, 'items' => $items, 'categories' => $categories,
            'selected' => $selected, 'collectionName' => $collectionName, 'collectionPath' => '/'.$slug,
            'title' => $title, 'type' => $type, 'seoRecord' => $selected, 'schema' => $schema,
            'sections' => $sections, 'ownSelected' => (bool) $ownSelected,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title, $selected && ! $ownSelected ? [$collectionName, '/'.$slug] : null),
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
        $section = $record->type === 'product' ? $site->sectionOf($record) : null;
        $parent = $record->type === 'product' ? $site->parentProduct($record) : null;
        if ($section) {
            $collectionName = $section->title;
        }
        $collectionPath = $section ? $site->recordPath($section) : '/'.$collectionSlug;
        $trail = [[$collectionName, $collectionPath]];
        if ($parent) {
            $trail[] = [$parent->label(), $site->recordPath($parent)];
        }
        $meta = $record->meta ?? [];
        $related = $site->content->filter(fn (Content $item) => in_array($item->id, $meta['related'] ?? []) && array_key_exists($item->type, config('kristal.collections')));
        $cover = $site->cover($record);
        if ($site->preview || empty($meta['related'])) {
            $related = collect($meta['editorial_links'] ?? [])->map(fn (string $path) => $site->pages()->get($path))->filter();
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => match (true) {
                $record->type === 'post' => 'BlogPosting', $record->type === 'product' => 'Product',
                $record->type === 'service' => 'Service', $record->slug === 'hakkimizda' => 'AboutPage', default => 'WebPage',
            },
            'name' => $record->label(),
            'description' => $meta['seo_description'] ?? $record->excerpt ?? $record->body,
            'url' => $site->seoLink($site->path),
        ];
        if ($cover !== null) {
            $schema['image'] = $cover;
        }
        if ($record->type === 'post') {
            $target = SiteSeo::validCanonical($meta['canonical'] ?? null) ? $meta['canonical'] : $site->path;
            $headingUrl = $site->seoLink($target, canonical: true);
            $publisher = self::publisher($site);
            $schema += array_filter([
                'headline' => $record->label(),
                'mainEntityOfPage' => $headingUrl,
                'inLanguage' => $site->locale,
                'datePublished' => $record->publicationDate()?->toIso8601String(),
                'dateModified' => $record->updated_at?->toIso8601String(),
                'author' => filled($meta['author'] ?? null) ? ['@type' => 'Person', 'name' => $meta['author']] : $publisher,
                'publisher' => $publisher,
                'articleSection' => $meta['blog_category'] ?? null,
                'wordCount' => $record->editorialWordCount(),
            ]);
            $schema['url'] = $headingUrl;
            if ($cover !== null) {
                $schema['image'] = ['@type' => 'ImageObject', 'url' => $cover, 'caption' => $site->coverAlt($record)];
            }
            $relatedContent = $related->whereIn('type', ['service', 'product', 'application']);
            $otherPosts = $site->latestPosts()->where('slug', '!=', $record->slug);
            $relatedPosts = $related->where('type', 'post')->where('slug', '!=', $record->slug)
                ->concat($otherPosts->filter(fn (Content $post) => ($post->meta['blog_category'] ?? null) === ($meta['blog_category'] ?? null)))
                ->concat($otherPosts)->unique('slug')->take(3);
        }

        if ($record->type === 'service') {
            $schema['provider'] = ['@type' => 'Organization', 'name' => $site->setting('title', 'Kristal Group'), 'url' => $site->seoLink('/')];
        }
        if (in_array($record->type, ['service', 'product', 'application'], true)) {
            // Articles that point back to this page are listed together with the ones it points to.
            $linking = $site->latestPosts()->filter(fn (Content $post) => in_array($site->path, $post->meta['editorial_links'] ?? [], true)
                || ($record->id && in_array($record->id, $post->meta['related'] ?? [])));
            $relatedPosts = $related->where('type', 'post')->concat($linking)->unique('slug')->take(3);
            $relatedContent = $related->whereIn('type', ['service', 'product', 'application']);
        }
        $faqSchema = empty($meta['faq']) ? null : [
            '@context' => 'https://schema.org', '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $item) => [
                '@type' => 'Question', 'name' => $item['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
            ], array_values($meta['faq'])),
        ];

        return view(match ($record->type) { 'post' => 'site.blog-detail', 'product' => 'site.product-detail', default => 'site.detail' }, [
            'site' => $site, 'record' => $record, 'related' => $related, 'noindex' => $noindex, 'schema' => $schema, 'faqSchema' => $faqSchema,
            'relatedContent' => $relatedContent ?? collect(), 'relatedPosts' => $relatedPosts ?? collect(),
            'title' => $record->label(), 'description' => $schema['description'],
            'seoRecord' => $record, 'ogImage' => $cover,
            'ogType' => $record->type === 'post' ? 'article' : 'website',
            'collectionName' => $collectionName, 'collectionPath' => $collectionPath,
            'section' => $section, 'parent' => $parent,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $record->label(), ...$trail),
        ]);
    }

    /** Becomes a LocalBusiness only once a verified postal address is published in Site Settings. */
    private static function organization(Site $site): array
    {
        $phone = $site->setting('phone') ? $site->telephone($site->setting('phone')) : null;
        $address = $site->setting('address');

        return array_filter([
            '@type' => $address ? 'LocalBusiness' : 'Organization',
            '@id' => $site->seoLink('/').'#organization',
            'name' => $site->setting('title', 'Kristal Group'),
            'legalName' => $site->setting('company'),
            'url' => $site->seoLink('/'),
            'logo' => $site->appearance->customImage('header_logo') ?? $site->asset(BrandAppearance::DEFAULT_IMAGES['header_logo']),
            'image' => $site->asset('site/images/og.webp'),
            'email' => $site->setting('email'),
            'telephone' => $phone,
            'address' => $address ? ['@type' => 'PostalAddress', 'streetAddress' => $address, 'addressCountry' => 'TR'] : null,
            'hasMap' => $address ? $site->map()['business_url'] : null,
            'contactPoint' => $phone ? array_filter([
                '@type' => 'ContactPoint', 'contactType' => 'customer service', 'telephone' => $phone,
                'email' => $site->setting('email'), 'availableLanguage' => 'tr',
            ]) : null,
        ]);
    }

    private static function publisher(Site $site): array
    {
        return [
            '@type' => 'Organization', 'name' => $site->setting('title', 'Kristal Group'), 'url' => $site->seoLink('/'),
            'logo' => ['@type' => 'ImageObject', 'url' => $site->appearance->customImage('header_logo') ?? $site->asset(BrandAppearance::DEFAULT_IMAGES['header_logo'])],
        ];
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
        if (! $quote) {
            $schema['mainEntity'] = self::organization($site);
        }

        return view($quote ? 'site.quote' : 'site.contact', [
            'site' => $site, 'title' => $title, 'quote' => $quote, 'schema' => $schema,
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title),
            'description' => $site->text($quote ? 'quote_description' : 'contact_intro'),
        ]);
    }

    public function support(): View
    {
        return self::supportView(new Site(path: '/destek'));
    }

    public static function supportView(Site $site): View
    {
        $title = 'Teknik Destek';

        return view('site.support', [
            'site' => $site, 'title' => $title,
            'schema' => ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $title, 'url' => $site->seoLink($site->path)],
            'breadcrumbs' => SiteSeo::breadcrumbs($site, $title),
            'description' => 'Soğutma sisteminizle ilgili arıza, bakım veya teknik sorularınızı bize iletin.',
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
