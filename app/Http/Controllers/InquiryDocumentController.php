<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class InquiryDocumentController
{
    public function __invoke(Inquiry $inquiry, string $document): BinaryFileResponse
    {
        Gate::authorize('view', $inquiry);
        abort_unless($inquiry->kind === 'quote' && $inquiry->reference, 404);
        $attachment = collect($inquiry->attachments ?? [])->firstWhere('id', $document);
        $path = 'inquiry-documents/'.$inquiry->reference.'/'.$document;
        abort_unless($attachment && $attachment['path'] === $path, 404);

        $disk = Storage::disk('local');
        $root = realpath($disk->path('inquiry-documents'));
        $file = realpath($disk->path($path));
        abort_unless($root && $file && is_file($file) && str_starts_with($file, $root.DIRECTORY_SEPARATOR), 404);
        $filename = preg_replace('/[\x00-\x1f\x7f]+/u', '_', str_replace(['/', '\\'], '_', $attachment['name'])) ?: $document;

        return response()->download($file, $filename, [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
