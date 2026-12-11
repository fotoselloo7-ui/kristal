<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

final class CpanelPackage
{
    private const DIRECTORIES = ['app', 'config', 'database/migrations', 'database/seeders', 'lang', 'resources/views', 'routes', 'public/site'];
    private const FILES = [
        '.env.example', 'artisan', 'bootstrap/app.php', 'bootstrap/providers.php', 'composer.json', 'composer.lock',
        'deploy/install.sql', 'deploy/server-setup.sh', 'deploy/README.md', 'KURULUM.md', 'ADMIN-KULLANIM.md', 'CHANGELOG.md', 'public/.htaccess', 'public/index.php',
        'public/css/kristal/admin.css',
    ];
    private const WRITABLE = [
        'bootstrap/cache', 'storage/app/private', 'storage/app/public', 'storage/framework/cache/data',
        'storage/framework/sessions', 'storage/framework/views', 'storage/logs',
    ];

    public function build(string $composer, callable $report): string
    {
        if (! class_exists(ZipArchive::class) || ! function_exists('proc_open')) {
            throw new RuntimeException('Paket oluşturmak için ZIP ve proc_open gerekir.');
        }
        $workspace = sys_get_temp_dir().'/kristal-cpanel-'.Str::uuid();
        $out = storage_path('app/private/releases');
        $name = 'netvera-kristal-group-v'.config('kristal.version').'.zip';
        File::makeDirectory($workspace, 0700);
        try {
            foreach (self::DIRECTORIES as $dir) {
                if (! File::copyDirectory(base_path($dir), $workspace.'/'.$dir)) {
                    throw new RuntimeException('Kaynak klasörü kopyalanamadı.');
                }
            }
            foreach (self::FILES as $file) {
                File::ensureDirectoryExists(dirname($workspace.'/'.$file));
                if (! File::copy(base_path($file), $workspace.'/'.$file)) {
                    throw new RuntimeException('Paket dosyası kopyalanamadı.');
                }
            }
            foreach (self::WRITABLE as $dir) {
                File::ensureDirectoryExists($workspace.'/'.$dir, 0750);
            }
            $command = str_ends_with(strtolower($composer), '.phar') ? [PHP_BINARY, $composer] : [$composer];
            $this->run([...$command, 'install', '--no-dev', '--no-interaction', '--prefer-dist',
                '--optimize-autoloader', '--no-scripts', '--no-plugins', '--no-progress'], $workspace, $report);
            $this->run([PHP_BINARY, 'artisan', 'package:discover', '--no-ansi'], $workspace, $report);
            $this->run([PHP_BINARY, 'artisan', 'filament:assets', '--no-ansi'], $workspace, $report);
            foreach (['public/css/filament', 'public/js/filament'] as $directory) {
                if (! is_dir($workspace.'/'.$directory)) {
                    throw new RuntimeException('Filament varlıkları oluşturulamadı.');
                }
            }
            File::ensureDirectoryExists($out, 0700);
            $temporary = $workspace.'/'.$name;
            $this->archive($workspace, $temporary);
            if (! File::move($temporary, $out.'/'.$name)) {
                throw new RuntimeException('Paket özel depoya taşınamadı.');
            }
            chmod($out.'/'.$name, 0600);

            return $out.'/'.$name;
        } finally {
            File::deleteDirectory($workspace);
        }
    }

    private function run(array $arguments, string $workspace, callable $report): void
    {
        $process = new Process($arguments, $workspace, [
            'APP_ENV' => 'production', 'APP_DEBUG' => 'false',
            'LARAVEL_STORAGE_PATH' => false, 'APP_CONFIG_CACHE' => false, 'APP_SERVICES_CACHE' => false,
            'APP_PACKAGES_CACHE' => false, 'APP_ROUTES_CACHE' => false, 'APP_EVENTS_CACHE' => false,
        ]);
        $process->setTimeout(600);
        $process->run();
        if (! $process->isSuccessful()) {
            throw new RuntimeException('Bağımlılık veya varlık komutu başarısız oldu ('.$arguments[count($arguments) - 2].').');
        }
        $report(implode(' ', array_slice($arguments, 1, 2)).' tamamlandı.');
    }

    private function archive(string $workspace, string $out): void
    {
        $zip = new ZipArchive();
        if ($zip->open($out, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
            throw new RuntimeException('ZIP paketi açılamadı.');
        }
        foreach (self::WRITABLE as $directory) {
            $zip->addEmptyDir($directory);
            // The web server serves uploads through public/storage, so only that folder is world-readable.
            $mode = match ($directory) { 'storage/app/private' => 0700, 'storage/app/public' => 0755, default => 0750 };
            $zip->setExternalAttributesName($directory.'/', ZipArchive::OPSYS_UNIX, (0040000 | $mode) << 16);
        }
        foreach (File::allFiles($workspace, true) as $file) {
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            if ($file->getPathname() === $out || $relative === basename($out)
                || str_starts_with($relative, 'bootstrap/cache/')
                || ($relative !== '.env.example' && preg_match('~(?:^|/)(?:\.git|\.github|\.idea|\.vscode|\.env(?:\.[^/]+)?)(?:/|$)~', $relative))
                || ($relative !== 'deploy/install.sql' && preg_match('/\.(?:log|sqlite3?|bak|pem|key|sql|zip)$/iD', $relative))) {
                continue;
            }
            if ($file->isLink() || ! $zip->addFile($file->getPathname(), $relative)) {
                throw new RuntimeException('Bir dosya ZIP paketine eklenemedi.');
            }
            $zip->setExternalAttributesName($relative, ZipArchive::OPSYS_UNIX, (0100000 | 0644) << 16);
        }
        if (! $zip->close()) {
            throw new RuntimeException('ZIP paketi kaydedilemedi.');
        }
    }
}
