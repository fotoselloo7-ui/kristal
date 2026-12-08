<?php

namespace App\Filament\Pages;

use App\Support\DatabaseBackup;
use App\Support\MediaBackup;
use App\Contracts\LicenseAdapter;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class Backups extends Page
{
    protected string $view = 'filament.pages.backups';
    protected static ?string $slug = 'yedekler';
    protected static ?string $title = 'Yedekleme ve Sistem';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-circle-stack';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function getViewData(): array
    {
        return [
            'files' => [...app(DatabaseBackup::class)->files(), ...app(MediaBackup::class)->files()],
            'licenseStatus' => app()->bound(LicenseAdapter::class)
                ? app(LicenseAdapter::class)->statusMessage() : 'Lisans bağdaştırıcısı yapılandırılmadı.',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createBackup')->label('SQL Yedeği Oluştur')->requiresConfirmation()
                ->modalSubmitActionLabel('SQL yedeğini oluştur')
                ->action(function (DatabaseBackup $backup): void {
                    abort_unless(static::canAccess(), 403);
                    try {
                        $file = RateLimiter::attempt('kristal-backup', 1, fn () => $backup->create(), 60);
                        if ($file === false) {
                            Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send();
                            return;
                        }
                        Notification::make()->title('SQL yedeği oluşturuldu.')->success()->send();
                    } catch (Throwable $error) {
                        report($error);
                        Notification::make()->title('Yedek oluşturulamadı.')->danger()->send();
                    }
                }),
            Action::make('createMediaBackup')->label('Medya Yedeği Oluştur')->requiresConfirmation()
                ->modalSubmitActionLabel('Medya yedeğini oluştur')
                ->action(function (MediaBackup $backup): void {
                    abort_unless(static::canAccess(), 403);
                    try {
                        $file = RateLimiter::attempt('kristal-media-backup', 1, fn () => $backup->create(), 60);
                        if ($file === false) {
                            Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send();
                            return;
                        }
                        Notification::make()->title('Medya yedeği oluşturuldu.')->success()->send();
                    } catch (Throwable $error) {
                        report($error);
                        Notification::make()->title('Medya yedeği oluşturulamadı.')->danger()->send();
                    }
                }),
        ];
    }
}
