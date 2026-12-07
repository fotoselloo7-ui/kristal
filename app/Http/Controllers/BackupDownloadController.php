<?php

namespace App\Http\Controllers;

use App\Support\DatabaseBackup;
use App\Support\MediaBackup;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupDownloadController
{
    public function __invoke(Request $request, DatabaseBackup $backup, MediaBackup $media, string $file): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user?->is_admin === true, 403);
        abort_if(config('kristal.require_totp') && ! $user->getAppAuthenticationSecret(), 403);
        $source = str_ends_with($file, '.zip') ? $media : $backup;
        abort_unless(in_array($file, $source->files(), true), 404);
        abort_if(is_link($source->directory().'/'.$file), 404);

        return response()->download($source->directory().'/'.$file, headers: ['Cache-Control' => 'private, no-store']);
    }
}
