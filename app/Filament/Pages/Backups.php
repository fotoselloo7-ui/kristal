<?php

namespace App\Filament\Pages;

use App\Support\DatabaseBackup;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class Backups extends Page
{
    protected string $view = 'filament.pages.backups';
    protected static ?string $slug = 'yedekler';
    protected static ?string $title = 'Veritabanı Yedekleri';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function getViewData(): array
    {
        return ['files' => app(DatabaseBackup::class)->files()];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createBackup')->label('SQL Yedeği Oluştur')->requiresConfirmation()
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
        ];
    }
}
