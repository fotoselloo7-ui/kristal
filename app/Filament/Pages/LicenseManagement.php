<?php

namespace App\Filament\Pages;

use App\Support\NetveraLicense;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\RateLimiter;

class LicenseManagement extends Page
{
    protected static ?string $slug = 'lisans';
    protected static ?string $title = 'Lisans Yönetimi';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-key';
    protected string $view = 'filament.pages.license';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    protected function getViewData(): array
    {
        $license = app(NetveraLicense::class);

        return ['license' => $license->details(), 'status' => $license->statusMessage()];
    }

    protected function getHeaderActions(): array
    {
        $license = app(NetveraLicense::class);

        return [
            Action::make('activate')->label('Lisansı etkinleştir')->visible(fn () =>
                $license->product() && ! in_array($license->details()['status'], ['active', 'grace'], true))
                ->schema([TextInput::make('license_key')->label('Lisans anahtarı')->password()->autocomplete('off')
                    ->required()->regex('/^[a-zA-Z0-9-]{8,128}$/D')->maxLength(128)])
                ->action(fn (array $data) => $this->run(fn () => $license->activate($data['license_key']))),
            Action::make('verify')->label('Şimdi kontrol et')->visible(fn () => $license->details()['hasKey'])
                ->action(fn () => $this->run(fn () => $license->check(force: true))),
            Action::make('deactivate')->label('Lisansı devre dışı bırak')->color('danger')
                ->visible(fn () => $license->details()['hasKey'])->requiresConfirmation()
                ->action(fn () => $this->run(fn () => $license->deactivate())),
        ];
    }

    private function run(\Closure $operation): void
    {
        abort_unless(static::canAccess(), 403);
        $status = RateLimiter::attempt('netvera:admin:'.auth()->id(), 3, $operation, 60);
        $success = in_array($status, ['active', 'deactivated'], true);
        $message = match ($status) {
            false => 'Bir dakika sonra tekrar deneyin.',
            'active' => 'Lisans doğrulandı.',
            'deactivated' => 'Lisans devre dışı bırakıldı.',
            'grace' => 'Sunucuya ulaşılamadı. Çevrimdışı tolerans uygulanıyor.',
            default => 'Lisans işlemi tamamlanamadı. Durum ve sunucu ayarlarını kontrol edin.',
        };
        Notification::make()->title($message)->status($success ? 'success' : 'warning')->send();
    }
}
