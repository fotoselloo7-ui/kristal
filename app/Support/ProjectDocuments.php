<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class ProjectDocuments
{
    public const TYPES = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

    public static function accepts(UploadedFile $file): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = self::TYPES[$extension] ?? null;
        $path = $file->getRealPath();
        if ($mime === null || $path === false || $file->getMimeType() !== $mime) {
            return false;
        }

        if ($extension === 'pdf') {
            $contents = file_get_contents($path);

            if ($contents === false
                || ! preg_match('/^%PDF-[12]\.\d[\r\n]/', $contents)
                || ! preg_match('/startxref\s+(\d+)\s+%%EOF\s*\z/', $contents, $trailer)
                || (int) $trailer[1] <= 0 || (int) $trailer[1] >= strlen($contents)) {
                return false;
            }
            $xref = substr($contents, (int) $trailer[1], 2048);

            return preg_match('/^xref\s+\d+\s+\d+\s+/', $xref)
                || (preg_match('/^\d+\s+\d+\s+obj\s*<</', $xref)
                    && preg_match('~/Type\s*/XRef\b~', explode('stream', $xref, 2)[0]));
        }

        $info = @getimagesize($path);
        if (! $info || $info['mime'] !== $mime || $info[0] * $info[1] > 16_000_000 || max($info[0], $info[1]) > 6000) {
            return false;
        }
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
        };

        return $image !== false;
    }

    public function store(array $files, string $reference): array
    {
        $documents = [];
        try {
            foreach ($files as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
                $filename = Str::uuid().'.'.$extension;
                $path = $file->storeAs('inquiry-documents/'.$reference, $filename, ['disk' => 'local', 'visibility' => 'private']);
                if (! $path) {
                    throw new RuntimeException('Teklif belgesi kaydedilemedi.');
                }
                $documents[] = [
                    'id' => $filename,
                    'path' => $path,
                    'name' => Str::limit($file->getClientOriginalName(), 160, ''),
                    'mime' => self::TYPES[$extension],
                    'size' => $file->getSize(),
                ];
            }
        } catch (Throwable $error) {
            $this->discard($documents);

            throw $error;
        }

        return $documents;
    }

    public function discard(array $documents): void
    {
        $paths = array_filter(array_column($documents, 'path'), fn ($path) =>
            is_string($path) && preg_match('~^inquiry-documents/KG-[a-z0-9]+/[a-f0-9-]{36}\.(?:pdf|jpe?g|png|webp)$~iD', $path));
        Storage::disk('local')->delete($paths);
    }
}
