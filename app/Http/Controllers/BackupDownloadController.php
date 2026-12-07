<?php

namespace App\Http\Controllers;

use App\Support\DatabaseBackup;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupDownloadController
{
    public function __invoke(Request $request, DatabaseBackup $backup, string $file): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user?->is_admin === true, 403);
        abort_if(config('kristal.require_totp') && ! $user->getAppAuthenticationSecret(), 403);
        abort_unless(in_array($file, $backup->files(), true), 404);

        return response()->download($backup->directory().'/'.$file, headers: ['Cache-Control' => 'private, no-store']);
    }
}
