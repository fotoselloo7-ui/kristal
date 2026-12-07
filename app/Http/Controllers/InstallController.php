<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class InstallController
{
    public function __invoke(Request $request)
    {
        $token = config('kristal.install_token_hash');
        if (! config('kristal.install_enabled') || blank($token) || (app()->isProduction() && ! $request->isSecure())) {
            return response('', 404);
        }

        $checks = $this->checks($request);
        if ($checks['Veritabanı bağlantısı'] && $this->locked()) {
            return response('', 404);
        }

        if ($request->isMethod('GET')) {
            return response()->view('setup', ['checks' => $checks])->header('Cache-Control', 'private, no-store');
        }

        abort_unless(! in_array(false, $checks, true), 503);
        $validated = $request->validate([
            'install_token' => ['required', 'string', 'max:128'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'max:72', 'confirmed', Password::min(12)],
        ]);
        if (! Hash::check($validated['install_token'], $token)) {
            throw ValidationException::withMessages(['install_token' => 'Kurulum kodu doğrulanamadı.']);
        }

        File::ensureDirectoryExists(storage_path('app/private'), 0700);
        $lock = fopen(storage_path('app/private/installation.lock'), 'c');
        if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
            abort(409);
        }
        try {
            if ($this->locked()) {
                return response('', 404);
            }
            foreach (['migrate', 'db:seed'] as $command) {
                if (Artisan::call($command, ['--force' => true]) !== 0) {
                    throw new RuntimeException('Kurulum komutu başarısız.');
                }
            }
            DB::transaction(function () use ($validated): void {
                $marker = SiteSetting::firstOrCreate(['key' => 'web_install_completed'], ['value' => ['installed' => false]]);
                $marker = SiteSetting::whereKey($marker->id)->lockForUpdate()->firstOrFail();
                abort_if(($marker->value['installed'] ?? false) || User::where('is_admin', true)->exists(), 409);
                $user = new User(collect($validated)->only(['name', 'email', 'password'])->all());
                $user->is_admin = true;
                $user->save();
                $marker->update(['value' => ['installed' => true]]);
            });
        } catch (Throwable $error) {
            report(new RuntimeException('Web kurulumu tamamlanamadı ('.$error::class.').'));
            abort(503, 'Kurulum tamamlanamadı.');
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }

        $request->session()->regenerate();

        return redirect('/admin/login');
    }

    private function locked(): bool
    {
        return (Schema::hasTable('users') && User::where('is_admin', true)->exists())
            || (Schema::hasTable('site_settings') && SiteSetting::where('key', 'web_install_completed')->exists());
    }

    private function checks(Request $request): array
    {
        $checks = ['PHP 8.3 veya üzeri' => PHP_VERSION_ID >= 80300];
        foreach (['curl', 'dom', 'fileinfo', 'gd', 'intl', 'mbstring', 'openssl', 'pdo_mysql', 'xml', 'xmlwriter', 'zip'] as $extension) {
            $checks['PHP '.$extension] = extension_loaded($extension);
        }
        $checks['GD WebP desteği'] = function_exists('imagewebp') && function_exists('imagecreatefromwebp');
        $root = $request->server('DOCUMENT_ROOT');
        $checks['Public dizini'] = ! app()->isProduction() || (is_string($root) && realpath($root) === realpath(public_path()));
        try {
            $checks['Veritabanı bağlantısı'] = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)
                && (bool) DB::connection()->getPdo();
        } catch (Throwable) {
            $checks['Veritabanı bağlantısı'] = false;
        }

        return $checks;
    }
}
