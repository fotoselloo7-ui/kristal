<?php

namespace App\Support;

use App\Models\Content;
use App\Models\MediaAsset;
use App\Models\SiteSetting;
use Database\Seeders\KristalContent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

final class Site
{
    public readonly Collection $content;
    public readonly array $settings;
    public readonly BrandAppearance $appearance;
    private ?Collection $library = null;

    public function __construct(public readonly bool $preview = false, public readonly string $path = '/', array $overlays = [], bool $offline = false)
    {
        $this->appearance = ($preview || $offline) ? new BrandAppearance() : BrandAppearance::current();
        $this->settings = ($preview || $offline)
            ? KristalContent::settings()
            : (SiteSetting::where('key', 'identity')->value('value') ?? []);

        $records = ($preview || $offline)
            ? collect(KristalContent::records())->map(fn (array $attributes) => new Content($attributes))->sortBy('sort_order')
            : Content::query()->where('locale', 'tr')->where('status', 'published')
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

    public function setting(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    public function link(string $path, bool $fragment = true): string
    {
        if (! self::internalPath($path)) {
            return $this->link('/');
        }

        if (! $this->preview) {
            return url($path);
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
        return $this->preview ? $this->prefix().$path : asset($path);
    }

    public function media(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }
        if (preg_match('~^site/images/[a-z0-9-]+\.webp$~D', $path) && is_file(public_path($path))) {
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
        return $this->libraryAlt($record->meta['library_cover'] ?? null) ?? $record->meta['alt'] ?? $record->label();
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
            ...array_column($record->meta['gallery'] ?? [], 'media_id'),
        ])->filter()->unique()->all())->get()->keyBy('id');
        if (! $this->library->has($id)) {
            $this->library->put($id, MediaAsset::find($id));
        }

        return $this->library->get($id);
    }

    public function publicPaths(): Collection
    {
        $collections = collect(config('kristal.collections'));
        $paths = collect(['/', '/iletisim', '/teklif', '/site-haritasi'])->concat($collections->map(fn ($entry) => '/'.$entry[0]));
        return $paths->concat($this->content
            ->filter(fn (Content $record) => $collections->has($record->type) || in_array($record->type, ['service-category', 'product-category'], true))
            ->map(fn (Content $record) => $this->recordPath($record)));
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

    public function featured(string $type): Collection
    {
        return $this->records($type)->filter(fn (Content $record) => $record->meta['featured'] ?? false);
    }

    public function telephone(?string $number): string
    {
        $digits = preg_replace('/[^0-9]/', '', $number ?? '');

        return str_starts_with($digits, '0') ? '+90'.substr($digits, 1) : '+'.$digits;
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

    private function prefix(): string
    {
        if ($this->path === '/404') {
            return '/kristal/';
        }

        $directory = trim($this->path, '/');

        return $directory === '' ? '' : str_repeat('../', substr_count($directory, '/') + 1);
    }
}
