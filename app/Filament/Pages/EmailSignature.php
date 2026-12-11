<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\MailSignature;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class EmailSignature extends Page
{
    protected static ?string $slug = 'e-posta-imzasi';
    protected static ?string $title = 'E-posta İmzası ve Banner';
    protected string $view = 'filament.pages.email-signature';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->form->fill(MailSignature::current());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('İmza')->columns(2)
                ->description('Siteden giden e-postaların altında görünür. Boş bıraktığınız alan gösterilmez.')->schema([
                    Toggle::make('enabled')->label('E-postalara imza ekle')->columnSpanFull(),
                    TextInput::make('name')->label('Ad soyad (isteğe bağlı)')->maxLength(80),
                    TextInput::make('title')->label('Görev (isteğe bağlı)')->maxLength(80),
                    TextInput::make('company')->label('Firma adı')->maxLength(80),
                    TextInput::make('company_line')->label('Ticari unvan')->maxLength(120),
                    TextInput::make('phone')->label('Telefon')->regex('/^[0-9 +()-]{7,20}$/D'),
                    TextInput::make('whatsapp')->label('WhatsApp')->regex('/^[0-9 +()-]{7,20}$/D'),
                    TextInput::make('email')->label('E-posta')->email()->maxLength(254),
                    TextInput::make('website')->label('Web adresi (https:// olmadan)')->regex('/^[a-z0-9.-]+$/iD')->maxLength(120),
                    TextInput::make('address')->label('Adres (isteğe bağlı)')->maxLength(200)->columnSpanFull(),
                ]),
            Section::make('Banner')->columns(2)
                ->description('Hazır banner soğuk depo görseliyle gelir. Kendi görselinizi yüklerseniz onun yerine o gösterilir.')->schema([
                    Toggle::make('show_banner')->label('İmzanın altında banner göster')->columnSpanFull(),
                    TextInput::make('banner_heading')->label('Başlık')->maxLength(60)
                        ->helperText('Virgülden sonraki kısım turkuaz görünür.'),
                    TextInput::make('banner_text')->label('Alt yazı')->maxLength(90),
                    TextInput::make('banner_button')->label('Düğme yazısı')->maxLength(30),
                    TextInput::make('banner_url')->label('Bağlantı (boşsa teklif sayfası)')->url()->regex('/^https:\/\//')->maxLength(300),
                    FileUpload::make('banner_image')->label('Kendi banner görseliniz (PNG veya JPEG, önerilen 1200×300)')
                        ->image()->acceptedFileTypes(['image/png', 'image/jpeg'])->maxSize(1024)
                        ->rules(['dimensions:max_width=2400,max_height=1200'])
                        ->disk('public')->directory(MailSignature::DIRECTORY)->visibility('public')
                        ->imagePreviewHeight('110')->columnSpanFull()
                        // A page without a model has no original value, so the stored banner is allowed explicitly.
                        ->preventFilePathTampering(allowFilePathUsing: fn (string $file): bool => $file === MailSignature::current()['banner_image']),
                ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = Arr::only($this->form->getState(), array_keys(MailSignature::defaults()));
        $previous = MailSignature::current()['banner_image'];
        SiteSetting::updateOrCreate(['key' => MailSignature::KEY], ['value' => $values]);
        if (is_string($previous) && str_starts_with($previous, MailSignature::DIRECTORY.'/') && $previous !== ($values['banner_image'] ?? null)) {
            Storage::disk('public')->delete($previous);
        }
        Notification::make()->title('E-posta imzası kaydedildi.')->success()->send();
    }

    protected function getViewData(): array
    {
        $signature = MailSignature::data();

        return [
            'signature' => $signature,
            // Webmail needs public addresses; sent messages embed the same files instead.
            'logoSrc' => MailSignature::siteUrl('site/images/logo-email.png'),
            'bannerSrc' => MailSignature::siteUrl($signature['banner_image'] ? 'storage/'.$signature['banner_image'] : 'site/images/mail-banner.jpg'),
        ];
    }
}
