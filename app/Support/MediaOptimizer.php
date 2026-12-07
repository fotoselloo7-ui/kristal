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

        $source = $file->getRealPath();
        $info = @getimagesize($source);
        if (! function_exists('imagewebp') || ! $info || max($info[0], $info[1]) > 6000
            || $info[0] * $info[1] > 12_000_000) {
            self::fail();
        }
        $image = match ($info['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/webp' => @imagecreatefromwebp($source),
            default => false,
        };
        if ($image === false) {
            self::fail();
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
        $ratio = min(1, 1920 / max(imagesx($image), imagesy($image)));
        $width = max(1, (int) round(imagesx($image) * $ratio));
        $height = max(1, (int) round(imagesy($image) * $ratio));
        $optimized = imagecreatetruecolor($width, $height);
        imagealphablending($optimized, false);
        imagesavealpha($optimized, true);
        imagecopyresampled($optimized, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        ob_start();
        try {
            $encoded = imagewebp($optimized, quality: 83);
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (! $encoded || ! $bytes || ! Storage::disk('public')->put($name.'.webp', $bytes)) {
            self::fail();
        }

        return $name.'.webp';
    }

    private static function fail(): never
    {
        throw ValidationException::withMessages([
            'file_path' => 'Dosya kaydedilemedi. Geçerli bir JPEG, PNG, WebP veya PDF yükleyin. Görseller 12 megapikseli aşmamalıdır.',
        ]);
    }
}
