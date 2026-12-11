<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

final class MediaOptimizer
{
    public const TYPES = ['image/webp', 'image/jpeg', 'image/png', 'application/pdf'];

    public static function store(TemporaryUploadedFile $file): string
    {
        $name = 'cms/library/'.Str::ulid();
        if ($file->getMimeType() === 'application/pdf') {
            $path = $file->storeAs('cms/library', basename($name).'.pdf', 'public');
            if ($path !== false) {
                return $path;
            }
            self::fail();
        }

        return self::storeImage($file, $name, 'file_path');
    }

    public static function storeBlogCover(TemporaryUploadedFile $file): string
    {
        return self::storeImage($file, 'cms/images/'.Str::ulid(), 'meta.cover_upload', [1280, 720]);
    }

    /** Square thumbnail for a customer comment; re-encoding also drops camera metadata. */
    public static function storeAvatar(TemporaryUploadedFile $file): string
    {
        return self::storeImage($file, 'cms/reviews/'.Str::ulid(), 'data.items', [160, 160]);
    }

    public static function isBlogCover(string $file): bool
    {
        $info = is_file($file) ? @getimagesize($file) : false;

        return $info && $info[0] === 1280 && $info[1] === 720 && $info['mime'] === 'image/webp';
    }

    private static function storeImage(TemporaryUploadedFile $file, string $name, string $field, ?array $dimensions = null): string
    {
        $source = $file->getRealPath();
        $info = @getimagesize($source);
        if (! function_exists('imagewebp') || ! $info || max($info[0], $info[1]) > 6000
            || $info[0] * $info[1] > 12_000_000) {
            self::fail($field);
        }
        $image = match ($info['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/webp' => @imagecreatefromwebp($source),
            default => false,
        };
        if ($image === false) {
            self::fail($field);
        }
        if ($info['mime'] === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($source)['Orientation'] ?? 1;
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
            $angle = match ($orientation) {
                3, 4 => 180,
                5, 8 => 90,
                6, 7 => -90,
                default => 0,
            };
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0);
            }
        }
        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);
        if ($dimensions) {
            [$width, $height] = $dimensions;
            $cropWidth = min($sourceWidth, (int) round($sourceHeight * $width / $height));
            $cropHeight = min($sourceHeight, (int) round($sourceWidth * $height / $width));
        } else {
            $ratio = min(1, 1920 / max($sourceWidth, $sourceHeight));
            $width = max(1, (int) round($sourceWidth * $ratio));
            $height = max(1, (int) round($sourceHeight * $ratio));
            $cropWidth = $sourceWidth;
            $cropHeight = $sourceHeight;
        }
        $cropWidth = max(1, $cropWidth);
        $cropHeight = max(1, $cropHeight);
        $optimized = imagecreatetruecolor($width, $height);
        imagealphablending($optimized, false);
        imagesavealpha($optimized, true);
        imagecopyresampled($optimized, $image, 0, 0, intdiv($sourceWidth - $cropWidth, 2), intdiv($sourceHeight - $cropHeight, 2),
            $width, $height, $cropWidth, $cropHeight);

        ob_start();
        try {
            $encoded = imagewebp($optimized, quality: 83);
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (! $encoded || ! $bytes || ! Storage::disk('public')->put($name.'.webp', $bytes)) {
            self::fail($field);
        }

        return $name.'.webp';
    }

    private static function fail(string $field = 'file_path'): never
    {
        throw ValidationException::withMessages([
            $field => 'Dosya kaydedilemedi. Geçerli bir dosya yükleyin. Görseller 12 megapikseli aşmamalıdır.',
        ]);
    }
}
