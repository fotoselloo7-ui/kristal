<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\SmtpSettings;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class SystemMail extends Page
{
    protected static ?string $slug = 'smtp';
    protected static ?string $title = 'SMTP Ayarları';
    protected static ?string $navigationParentItem = 'Yedekleme ve Sistem';
    protected string $view = 'filament.pages.settings-form';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->fillForm();
    }

    public function form(Schema $schema): Schema
    {
        $enabled = fn (Get $get): bool => (bool) $get('enabled');

        return $schema->statePath('data')->components([
            Section::make('Gönderim ayarları')->columns(2)
                ->description('Sunucu, port ve şifreleme değerlerini cPanel → Email Accounts → Connect Devices ekranından aynen alın. 465 portu TLS, 587 portu STARTTLS kullanır.')->schema([
                Toggle::make('enabled')->label('Bu SMTP ayarlarını kullan')->live()->columnSpanFull(),
                TextInput::make('host')->label('Sunucu')->regex('/^[a-zA-Z0-9.-]+$/D')->maxLength(253)->required($enabled),
                TextInput::make('port')->label('Port')->integer()->minValue(1)->maxValue(65535)->required($enabled),
                Select::make('scheme')->label('Şifreli bağlantı')->options(['smtp' => 'STARTTLS', 'smtps' => 'TLS'])
                    ->required($enabled),
                TextInput::make('from')->label('Gönderen e-posta')->email()->maxLength(254)->required($enabled),
                TextInput::make('username')->label('Kullanıcı adı')->maxLength(254),
                TextInput::make('password')->label('Yeni SMTP parolası')->password()->maxLength(255)
                    ->helperText('Boş bıraktığınızda kayıtlı parola korunur.'),
                Toggle::make('clear_password')->label('Kayıtlı parolayı sil'),
                TextInput::make('recipient')->label('Teklif ve mesaj bildirim adresi')->email()->maxLength(254),
                Toggle::make('send_receipt')->label('Talep sahibine "talebiniz alındı" e-postası gönder')->columnSpanFull(),
            ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = $this->form->getState();
        $settings = Arr::except($values, ['password', 'clear_password']);
        $settings['encrypted_password'] = match (true) {
            filled($values['password']) => Crypt::encryptString($values['password']),
            (bool) $values['clear_password'] => null,
            default => SmtpSettings::current()['encrypted_password'] ?? null,
        };
        SiteSetting::updateOrCreate(['key' => 'smtp'], ['value' => $settings]);
        $this->fillForm();
        Notification::make()->title('SMTP ayarları kaydedildi.')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testMail')->label('SMTP test iletisi gönder')
                ->schema([TextInput::make('to')->label('Test alıcısı')->email()->required()->maxLength(254)->default('info@kristalgroups.com')])
                ->action(function (array $data): void {
                    abort_unless(static::canAccess(), 403);
                    $settings = SmtpSettings::current();
                    if (empty($settings['enabled'])) {
                        Notification::make()->title('Önce SMTP ayarlarını kaydedip etkinleştirin.')->warning()->send();
                        return;
                    }
                    try {
                        $sent = RateLimiter::attempt('kristal-smtp:'.auth()->id(), 2, function () use ($settings, $data): void {
                            SmtpSettings::mailer($settings)->raw('Kristal Group SMTP bağlantı testi.', fn ($message) =>
                                $message->to($data['to'])->subject('Kristal Group SMTP testi'));
                        }, 60);
                        if ($sent === false) {
                            Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send();
                            return;
                        }
                        Notification::make()->title('Test iletisi SMTP sunucusuna teslim edildi.')->success()->send();
                    } catch (Throwable) {
                        Notification::make()->title('Test gönderimi başarısız oldu. Sunucu, TLS ve hesap bilgilerini kontrol edin.')->danger()->send();
                    }
                }),
        ];
    }

    private function fillForm(): void
    {
        $saved = Arr::except(SmtpSettings::current(), ['encrypted_password']);
        $this->form->fill($saved + [
            'enabled' => false, 'from' => 'info@kristalgroups.com', 'username' => 'info@kristalgroups.com',
            'recipient' => 'info@kristalgroups.com', 'send_receipt' => false, 'clear_password' => false,
        ]);
    }
}
