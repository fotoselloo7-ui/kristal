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

    public function __construct(public readonly bool $preview = false, public readonly string $path = '/')
    {
        $this->appearance = $preview ? new BrandAppearance() : BrandAppearance::current();
        $this->settings = $preview
            ? KristalContent::settings()
            : (SiteSetting::where('key', 'identity')->value('value') ?? []);

        $this->content = $preview
            ? collect(KristalContent::records())->map(fn (array $attributes) => new Content($attributes))->sortBy('sort_order')
            : Content::query()->where('locale', 'tr')->where('status', 'published')
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->orderBy('sort_order')->orderBy('id')->get();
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
        $libraryId = $record->meta['library_cover'] ?? null;
        if (! $this->preview && $libraryId !== null) {
            $this->library ??= MediaAsset::whereKey($this->content->pluck('meta.library_cover')->filter()->all())->get()->keyBy('id');
            $asset = $this->library->get($libraryId) ?? MediaAsset::find($libraryId);
            if ($asset !== null) {
                return $this->media($asset->file_path);
            }
        }

        return $this->media($record->cover());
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
        if (in_array($record->type, ['service-category', 'product-category'], true)) {
            $type = str($record->type)->before('-category')->toString();

            return '/'.config("kristal.collections.{$type}.0").'/kategori/'.$record->slug;
        }

        return '/'.config("kristal.collections.{$record->type}.0").'/'.$record->slug;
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
        $directory = trim($this->path, '/');

        return $directory === '' ? '' : str_repeat('../', substr_count($directory, '/') + 1);
    }
}
