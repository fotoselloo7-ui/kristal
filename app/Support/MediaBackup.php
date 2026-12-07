<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

final class MediaBackup
{
    public function files(): array
    {
        return collect(File::glob($this->directory().'/kristal-media-*.zip'))
            ->map(fn (string $path): string => basename($path))->sortDesc()->values()->all();
    }

    public function directory(): string
    {
        return storage_path('app/private/backups');
    }

    public function create(): string
    {
        $directory = $this->directory();
        File::ensureDirectoryExists($directory, 0700);
        $name = 'kristal-media-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(8)).'.zip';
        $partial = $directory.'/'.$name.'.tmp';
        $disk = Storage::disk('public');
        $root = realpath($disk->path('cms'));
        $zip = new ZipArchive();
        if ($zip->open($partial, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
            throw new RuntimeException('Medya arşivi açılamadı.');
        }

        $closed = false;
        try {
            $zip->addEmptyDir('cms');
            foreach ($disk->allFiles('cms') as $path) {
                $resolved = realpath($disk->path($path));
                if ($root === false || $resolved === false || is_link($disk->path($path))
                    || ! str_starts_with($resolved, $root.DIRECTORY_SEPARATOR) || ! $zip->addFile($resolved, $path)) {
                    throw new RuntimeException('Bir medya dosyası arşive eklenemedi.');
                }
            }
            if (! $zip->close()) {
                throw new RuntimeException('Medya arşivi kapatılamadı.');
            }
            $closed = true;
            chmod($partial, 0600);
            if (! rename($partial, $directory.'/'.$name)) {
                throw new RuntimeException('Medya yedeği kaydedilemedi.');
            }
        } finally {
            if (! $closed) {
                $zip->unchangeAll();
                $zip->close();
            }
            File::delete($partial);
        }

        return $name;
    }
}
