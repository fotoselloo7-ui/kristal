<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\MapSettings;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class LocationSettings extends Page
{
    protected static ?string $slug = 'konum-harita';
    protected static ?string $title = 'Konum ve Harita Ayarları';
    protected string $view = 'filament.pages.settings-form';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->form->fill(Arr::except(MapSettings::current(), ['directions_url']));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Google Haritalar')->columns(2)
                ->description('Yalnız Google Haritalar yerleştirme adresi kabul edilir. HTML veya iframe kodu değil, src="…" içindeki adresi yapıştırın.')
                ->schema([
                    Textarea::make('embed_url')->label('Harita yerleştirme (iframe) adresi')->rows(4)->maxLength(2000)->required()
                        ->regex(MapSettings::EMBED_PATTERN)
                        ->validationMessages(['regex' => 'Adres https://www.google.com/maps/embed?pb= ile başlamalıdır.'])->columnSpanFull(),
                    TextInput::make('business_url')->label('Google Haritalar işletme bağlantısı')->maxLength(500)->required()
                        ->regex(MapSettings::LINK_PATTERN)->columnSpanFull(),
                    TextInput::make('place_id')->label('Doğrulanmış Place ID')->maxLength(255)->regex(MapSettings::PLACE_ID_PATTERN)
                        ->helperText('Google Place ID Finder ile işletmeyi seçip kopyalayın. İframe içindeki onaltılık kod Place ID değildir.')->columnSpanFull(),
                    TextInput::make('title')->label('Harita başlığı')->required()->maxLength(120)->columnSpanFull(),
                    Toggle::make('show_home')->label('Ana sayfada göster'),
                    Toggle::make('show_contact')->label('İletişim sayfasında göster'),
                    TextInput::make('height')->label('Masaüstü yüksekliği (px)')->integer()->minValue(300)->maxValue(480)->required(),
                    TextInput::make('height_mobile')->label('Mobil yüksekliği (px)')->integer()->minValue(220)->maxValue(340)->required(),
                ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = Arr::only($this->form->getState(), array_keys(MapSettings::defaults()));
        SiteSetting::updateOrCreate(['key' => MapSettings::KEY], ['value' => $values]);
        Notification::make()->title('Konum ayarları kaydedildi.')->success()->send();
    }
}
