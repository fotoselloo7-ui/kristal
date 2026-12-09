<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MediaAsset extends Model
{
    protected $fillable = ['title', 'file_path', 'alt_text'];

    protected static function booted(): void
    {
        static::deleting(function (self $asset): void {
            if ($asset->isInUse()) {
                throw ValidationException::withMessages(['file_path' => 'Bu dosya içeriklerde kullanılıyor.']);
            }
        });
        static::deleted(fn (self $asset) => self::removeUnusedFile($asset->file_path));
        static::updated(function (self $asset): void {
            if ($asset->wasChanged('file_path')) {
                self::removeUnusedFile($asset->getOriginal('file_path'));
            }
        });
    }

    public function isImage(): bool
    {
        return in_array(strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    public static function imageOptions(): array
    {
        return self::orderBy('title')->get(['id', 'title', 'file_path'])
            ->filter->isImage()->pluck('title', 'id')->all();
    }

    public function isInUse(): bool
    {
        return self::hasReference($this->file_path, (string) $this->id);
    }

    private static function matches(array $values, string $path, ?string $id): bool
    {
        foreach ($values as $key => $value) {
            if (is_array($value) && self::matches($value, $path, $id)) {
                return true;
            }
            if ($value === $path || ($id !== null && in_array($key, ['library_cover', 'og_media_id', 'media_id', 'thumbnail_media_id'], true)
                && is_scalar($value) && (string) $value === $id)) {
                return true;
            }
        }

        return false;
    }

    private static function hasReference(string $path, ?string $id = null): bool
    {
        if (Content::where('cover_path', $path)->exists()) {
            return true;
        }

        return Content::select('meta')->whereNotNull('meta')->cursor()
            ->contains(fn (Content $record) => self::matches($record->meta ?? [], $path, $id))
            || SiteSetting::select('value')->cursor()
                ->contains(fn (SiteSetting $setting) => self::matches($setting->value ?? [], $path, $id));
    }

    private static function removeUnusedFile(string $path): void
    {
        if (! preg_match('#^cms/library/[a-zA-Z0-9._-]+\.(?:jpe?g|png|webp|pdf)$#iD', $path)) {
            return;
        }
        DB::afterCommit(function () use ($path): void {
            if (! self::where('file_path', $path)->exists() && ! self::hasReference($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}
