<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

final class DatabaseBackup
{
    public function directory(): string
    {
        return storage_path('app/private/backups');
    }

    public function files(): array
    {
        return collect(File::glob($this->directory().'/kristal-*.sql'))
            ->map(fn (string $path): string => basename($path))->sortDesc()->values()->all();
    }

    public function create(): string
    {
        $connection = DB::connection()->getConfig();
        if (! in_array($connection['driver'], ['mysql', 'mariadb'], true)) {
            throw new RuntimeException('Bu komut MySQL veya MariaDB bağlantısı gerektirir.');
        }

        $directory = $this->directory();
        File::ensureDirectoryExists($directory, 0700);
        $name = 'kristal-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(8)).'.sql';
        $partial = $directory.'/'.$name.'.tmp';
        $options = tempnam($directory, 'db-client-');
        if ($options === false || realpath(dirname($options)) !== realpath($directory)) {
            if ($options !== false) {
                File::delete($options);
            }
            throw new RuntimeException('Özel yedek klasörüne yazılamadı.');
        }

        try {
            $client = "[client]\n";
            foreach (['host' => 'host', 'port' => 'port', 'username' => 'user', 'password' => 'password', 'unix_socket' => 'socket'] as $key => $option) {
                if (isset($connection[$key]) && $connection[$key] !== '') {
                    $value = addcslashes((string) $connection[$key], "\\\"\n\r\t");
                    $client .= $option.'="'.$value."\"\n";
                }
            }
            if (file_put_contents($options, $client, LOCK_EX) === false) {
                throw new RuntimeException('Yedekleme ayarları yazılamadı.');
            }
            chmod($options, 0600);

            $command = new Process([
                config('kristal.dump_binary'), '--defaults-file='.$options, '--single-transaction',
                '--quick', '--skip-lock-tables', '--no-tablespaces', '--default-character-set=utf8mb4',
                '--result-file='.$partial, '--', $connection['database'],
            ]);
            $command->setTimeout(180);
            $command->disableOutput();
            if ($command->run() !== 0 || ! is_file($partial) || filesize($partial) === 0) {
                throw new RuntimeException('SQL yedeği oluşturulamadı. Yedekleme programını ve veritabanı izinlerini kontrol edin.');
            }

            chmod($partial, 0600);
            if (! rename($partial, $directory.'/'.$name)) {
                throw new RuntimeException('SQL yedeği kaydedilemedi.');
            }
        } finally {
            File::delete([$options, $partial]);
        }

        return $name;
    }
}
