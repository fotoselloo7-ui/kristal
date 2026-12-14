<?php

namespace App\Support;

use App\Models\Content;
use App\Models\MediaAsset;
use App\Models\SiteSetting;
use Database\Seeders\KristalContent;
use Database\Seeders\KristalBlog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class Site
{
    public const WHATSAPP_MESSAGES = [
        'whatsapp_message' => 'Merhaba, Kristal Group hizmetleri hakkında bilgi almak istiyorum.',
        'whatsapp_product_message' => 'Merhaba, :name hakkında bilgi ve teklif almak istiyorum.',
        'whatsapp_service_message' => 'Merhaba, :name hakkında bilgi almak istiyorum.',
    ];

    public readonly Collection $content;
    public readonly array $settings;
    public readonly BrandAppearance $appearance;
    public readonly array $languages;
    public readonly array $language;
    private readonly array $labels;
    private ?Collection $library = null;
    private ?Collection $availablePages = null;

    public function __construct(public readonly bool $preview = false, public readonly string $path = '/', array $overlays = [],
        bool $offline = false, public readonly string $locale = 'tr', ?array $languages = null)
    {
        $this->languages = $languages ?? (($preview || $offline) ? SiteLanguages::defaults() : SiteLanguages::all());
        $this->language = $this->languages[$locale] ?? [];
        $this->labels = SiteLanguages::dictionary($locale, $this->language['labels'] ?? []);
        $this->appearance = ($preview || $offline) ? new BrandAppearance() : BrandAppearance::current();
        $this->settings = ($preview || $offline)
            ? KristalContent::settings()
            : (SiteSetting::where('key', 'identity')->value('value') ?? []);

        $records = ($preview || $offline)
            ? collect([...KristalContent::records(), ...($preview ? KristalBlog::previewPosts() : [])])
                ->map(fn (array $attributes) => new Content($attributes))->sortBy('sort_order')
            : Content::query()->where('locale', $locale)->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->orderBy('sort_order')->orderBy('id')->get();

        foreach ($overlays as $record) {
            $records = $records->reject(fn (Content $published) => $published->id === $record->id)->push($record);
        }
        $this->content = $overlays === [] ? $records : $records->sortBy(['sort_order', 'id']);
    }

    public function records(string $type): Collection
    {
        return $this->content->where('type', $type)->values();
    }

    public function record(string $type, string $slug): ?Content
    {
        return $this->records($type)->firstWhere('slug', $slug);
    }

    public function latestPosts(): Collection
    {
        return $this->records('post')->sortByDesc(
            fn (Content $post): array => [$post->publicationDate()?->timestamp ?? 0, $post->id ?? $post->sort_order],
        )->values();
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        if ($this->locale !== 'tr' && in_array($key, ['description', 'address'], true)) {
            return $this->language[$key] ?? $default;
        }

        return $this->settings[$key] ?? $default;
    }

    public function text(string $key, array $replace = []): string
    {
        $text = $this->labels[$key] ?? SiteLanguages::dictionary('tr')[$key] ?? '';

        return $replace === [] ? $text : strtr($text, $replace);
    }

    public function link(string $path, bool $fragment = true): string
    {
        if (! self::internalPath($path)) {
            return $this->link('/');
        }

        if (! $this->preview) {
            if ($path === '/' && $this->locale !== 'tr' && ! $this->canLink('/') && $this->canLink('/site-haritasi')) {
                $path = '/site-haritasi';
            }
            return url(SiteLanguages::path($path, $this->locale, $this->language));
        }

        [$route, $anchor] = array_pad(explode('#', $path, 2), 2, null);
        $route = trim($route, '/');
        return $this->prefix().($route === '' ? '' : $route.'/').'index.html'.($anchor && $fragment ? '#'.$anchor : '');
    }

    public static function internalPath(mixed $path): bool
    {
        return is_string($path) && preg_match('~^/(?:[a-z0-9-]+(?:/[a-z0-9-]+)*)?(?:#[a-z0-9-]+)?$~D', $path) === 1;
    }

    public function asset(string $path): string
    {
        // Stylesheets and scripts are cached for a week; the file time shows an update at once.
        if (! $this->preview && preg_match('/\.(css|js)$/', $path) && is_file(public_path($path))) {
            return asset($path).'?v='.filemtime(public_path($path));
        }

        return $this->preview ? $this->prefix().$path : asset($path);
    }

    public function seoLink(string $path, bool $canonical = false): string
    {
        $publishedPath = $canonical ? SiteSeo::canonicalPath($path, $this->locale, $this->languages)
            : SiteLanguages::path($path, $this->locale, $this->language);

        return app()->isProduction() ? rtrim((string) config('app.url'), '/').$publishedPath : url($publishedPath);
    }

    public function media(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }
        if (preg_match('~^site/images/(?:blog/)?[a-z0-9-]+\.webp$~D', $path) && is_file(public_path($path))) {
            return $this->asset($path);
        }
        if (! $this->preview && preg_match('~^cms/[a-z0-9/_-]+\.(?:webp|jpg|jpeg|png|pdf)$~iD', $path) && ! str_contains($path, '//')) {
            return Storage::disk('public')->url($path);
        }

        return null;
    }

    public function cover(Content $record): ?string
    {
        return $this->libraryImage($record->meta['library_cover'] ?? null) ?? $this->media($record->cover());
    }

    public function coverAlt(Content $record): string
    {
        if ($record->type === 'post' && filled($record->meta['alt'] ?? null)) {
            return $record->meta['alt'];
        }

        return $this->libraryAlt($record->meta['library_cover'] ?? null) ?? $record->meta['alt'] ?? $record->label();
    }

    public function blogThumbnail(Content $record): ?string
    {
        $meta = $record->meta ?? [];
        if ($this->preview) {
            return $this->media($meta['thumbnail'] ?? null);
        }
        $asset = $this->libraryAsset($meta['library_cover'] ?? null);
        if (! $record->cover_path || $asset?->file_path !== 'cms/library/'.basename($record->cover_path)) {
            return null;
        }

        return $this->libraryImage($meta['thumbnail_media_id'] ?? null);
    }

    public function libraryImage(int | string | null $id): ?string
    {
        $asset = $this->libraryAsset($id);

        return $asset?->isImage() ? $this->media($asset->file_path) : null;
    }

    public function libraryAlt(int | string | null $id): ?string
    {
        return $this->libraryAsset($id)?->alt_text;
    }

    private function libraryAsset(int | string | null $id): ?MediaAsset
    {
        if ($this->preview || ! ctype_digit((string) $id)) {
            return null;
        }

        $this->library ??= MediaAsset::whereKey($this->content->flatMap(fn (Content $record) => [
            $record->meta['library_cover'] ?? null,
            $record->meta['og_media_id'] ?? null,
            $record->meta['thumbnail_media_id'] ?? null,
            ...array_column($record->meta['blocks'] ?? [], 'media_id'),
            ...array_column($record->meta['gallery'] ?? [], 'media_id'),
        ])->filter()->unique()->all())->get()->keyBy('id');
        if (! $this->library->has($id)) {
            $this->library->put($id, MediaAsset::find($id));
        }

        return $this->library->get($id);
    }

    public function publicPaths(): Collection
    {
        return $this->pages()->keys();
    }

    public function pages(): Collection
    {
        if ($this->availablePages !== null) {
            return $this->availablePages;
        }
        $pages = collect();
        if ($this->locale === 'tr' || ($this->record('section', 'hero') && $this->records('slide')->isNotEmpty() && $this->records('menu')->isNotEmpty())) {
            $pages->put('/', null);
        }
        if ($this->locale === 'tr' || ! empty($this->language['forms'])) {
            $pages->put('/iletisim', null)->put('/teklif', null);
        }
        if ($this->locale === 'tr') {
            $pages->put('/destek', null);
        }
        foreach (config('kristal.collections') as $type => [$slug]) {
            if ($this->locale === 'tr' || $this->records($type)->isNotEmpty() || $this->records($type.'-category')->isNotEmpty()) {
                $pages->put('/'.$slug, null);
            }
        }
        foreach ($this->content as $record) {
            if (in_array($record->type, SiteSeo::types(), true)) {
                $pages->put($this->recordPath($record), $record);
            }
        }
        if ($pages->isNotEmpty()) {
            $pages->put('/site-haritasi', null);
        }

        return $this->availablePages = $pages;
    }

    public function canLink(string $path): bool
    {
        return self::internalPath($path) && ($this->locale === 'tr' || $this->pages()->has(explode('#', $path, 2)[0]));
    }

    public function languageLinks(?Content $record = null, bool $indexedOnly = false, ?string $pagePath = null, array $sites = [], array $seo = []): array
    {
        if ($this->preview || $this->path === '/404') {
            return [];
        }
        $languages = $this->languages;
        uksort($languages, fn (string $left, string $right) => ($languages[$left]['order'] ?? 0) <=> ($languages[$right]['order'] ?? 0));
        $links = [];
        foreach ($languages as $code => $language) {
            if (! SiteLanguages::published($code, $language)) {
                continue;
            }
            $other = $sites[$code] ?? ($code === $this->locale ? $this : new self(locale: $code, languages: $this->languages));
            $path = $pagePath ?? $this->path;
            $translated = null;
            if ($record !== null) {
                $source = $record->locale === 'tr' ? $record->id : ($record->meta['translation_of'] ?? null);
                $translated = $code === $this->locale ? $record : $other->records($record->type)->first(
                    fn (Content $candidate): bool => $source !== null && (int) $source === (int) ($code === 'tr' ? $candidate->id : ($candidate->meta['translation_of'] ?? 0)),
                );
                $path = $translated ? $other->recordPath($translated) : null;
            }
            if ($path === null || ! $other->publicPaths()->contains($path)) {
                if ($indexedOnly || ! $other->canLink('/site-haritasi')) {
                    continue;
                }
                $path = $other->canLink('/') ? '/' : '/site-haritasi';
            }
            if ($indexedOnly && (SiteSeo::emptyCollection($other, $path, $translated)
                || ! SiteSeo::indexable($path, $code, $translated, $seo[$code] ?? null))) {
                continue;
            }
            $links[$code] = ['href' => $indexedOnly ? $other->seoLink($path) : $other->link($path),
                'name' => $language['name'], 'flag' => $language['flag'] ?? strtoupper($code)];
        }

        return $links;
    }

    public function recordPath(Content $record): string
    {
        return self::pathFor($record);
    }

    public static function pathFor(Content $record, ?string $slug = null): string
    {
        $slug ??= $record->slug;
        if (in_array($record->type, ['service-category', 'product-category'], true)) {
            $type = str($record->type)->before('-category')->toString();

            return '/'.config("kristal.collections.{$type}.0").'/kategori/'.$slug;
        }

        return '/'.config("kristal.collections.{$record->type}.0").'/'.$slug;
    }

    /** Product categories that form their own menu section (for example "Cihazlar"). */
    public function ownSections(): Collection
    {
        return $this->records('product-category')->filter(fn (Content $category) => $category->meta['own_menu'] ?? false)->values();
    }

    /** The menu section a product belongs to; null when it is listed under Ürünler. */
    public function sectionOf(Content $product): ?Content
    {
        return $this->ownSections()->firstWhere('slug', $product->meta['category'] ?? null);
    }

    /** Parent of a sub tab, when that parent is published. */
    public function parentProduct(Content $product): ?Content
    {
        $parent = $product->meta['parent'] ?? null;

        return $parent && $parent !== $product->slug ? $this->record('product', $parent) : null;
    }

    /** Sub tabs of a product, for example the door types. */
    public function subProducts(Content $product): Collection
    {
        return $this->records('product')->filter(fn (Content $item) => ($item->meta['parent'] ?? null) === $product->slug && $item->slug !== $product->slug)->values();
    }

    /** Top level products of one section; without a section, the ones listed under Ürünler. */
    public function catalogue(?string $section = null): Collection
    {
        $own = $this->ownSections()->pluck('slug')->all();

        return $this->records('product')
            ->filter(fn (Content $item) => ! $this->parentProduct($item))
            ->filter(fn (Content $item) => $section === null
                ? ! in_array($item->meta['category'] ?? null, $own, true)
                : ($item->meta['category'] ?? null) === $section)
            ->values();
    }

    public function featured(string $type): Collection
    {
        return $this->records($type)->filter(fn (Content $record) => $record->meta['featured'] ?? false);
    }

    public function telephone(?string $number): string
    {
        $digits = preg_replace('/[^0-9]/', '', $number ?? '');

        return str_starts_with($digits, '0') ? '+90'.substr($digits, 1) : '+'.$digits;
    }

    /** Prefilled chat link for the current page, or null when WhatsApp is switched off. */
    public function whatsappUrl(?Content $record = null): ?string
    {
        $number = $this->setting('whatsapp');
        if (blank($number) || ! ($this->setting('whatsapp_enabled') ?? true)) {
            return null;
        }
        $key = match ($record?->type) { 'product' => 'whatsapp_product_message', 'service' => 'whatsapp_service_message', default => 'whatsapp_message' };
        $message = $this->locale === 'tr' ? ($this->setting($key) ?: self::WHATSAPP_MESSAGES[$key]) : '';
        $message = str_replace([':name', '[ürün adı]', '[hizmet adı]'], $record?->label() ?? '', $message);

        return 'https://wa.me/'.ltrim($this->telephone($number), '+').($message === '' ? '' : '?text='.rawurlencode($message));
    }

    public function map(): array
    {
        return MapSettings::current($this->preview);
    }

    public function socialLinks(): array
    {
        return SocialLinks::current($this->preview);
    }

    public function footerCredit(): ?array
    {
        return FooterCredit::current($this->locale, $this->preview);
    }

    public function trackingIds(): array
    {
        if ($this->preview) {
            return [];
        }

        return array_filter([
            'analytics' => preg_match('/^G-[A-Z0-9]{4,20}$/D', config('kristal.analytics_id') ?? '') ? config('kristal.analytics_id') : null,
            'ads' => preg_match('/^AW-[0-9]{5,20}$/D', config('kristal.ads_id') ?? '') ? config('kristal.ads_id') : null,
        ]);
    }

    public function measuresInteractions(): bool
    {
        return ! $this->preview && $this->path !== '/404' && (bool) config('kristal.metrics_enabled');
    }

    private function prefix(): string
    {
        if ($this->path === '/404') {
            return '/kristal/';
        }

        $directory = trim($this->path, '/');

        return $directory === '' ? '' : str_repeat('../', substr_count($directory, '/') + 1);
    }
}
