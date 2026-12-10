<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Support\Site;
use Filament\Forms\Components\Toggle;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static ?string $modelLabel = 'Site Ayarları';
    protected static ?string $pluralModelLabel = 'Site Ayarları';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('key', 'identity');
    }

    public static function form(Schema $schema): Schema
    {
        $phone = '/^\+?(?:\d[ .()-]*){10,15}$/D';

        return $schema->components([
            TextInput::make('value.title')->label('Site adı')->required()->maxLength(80),
            TextInput::make('value.company')->label('Firma unvanı')->required()->maxLength(150),
            TextInput::make('value.phone')->label('Telefon')->tel()->regex($phone)->maxLength(25),
            TextInput::make('value.mobile')->label('Cep telefonu')->tel()->regex($phone)->maxLength(25),
            TextInput::make('value.whatsapp')->label('WhatsApp')->tel()->regex($phone)->maxLength(25),
            TextInput::make('value.email')->label('Yayımlanacak e-posta')->email()->maxLength(254),
            Toggle::make('value.whatsapp_enabled')->label('Sabit WhatsApp butonunu göster')->default(true)
                ->afterStateHydrated(fn (Toggle $component, $state) => $component->state($state ?? true))->columnSpanFull(),
            Textarea::make('value.whatsapp_message')->label('WhatsApp genel mesajı')->maxLength(250)
                ->placeholder(Site::WHATSAPP_MESSAGES['whatsapp_message']),
            Textarea::make('value.whatsapp_product_message')->label('WhatsApp ürün mesajı')->maxLength(250)
                ->placeholder(Site::WHATSAPP_MESSAGES['whatsapp_product_message'])->helperText(':name ürün adıyla değiştirilir.'),
            Textarea::make('value.whatsapp_service_message')->label('WhatsApp hizmet mesajı')->maxLength(250)
                ->placeholder(Site::WHATSAPP_MESSAGES['whatsapp_service_message'])->helperText(':name hizmet adıyla değiştirilir.'),
            TextInput::make('value.domain')->label('Alan adı')->regex('/^(?:[a-z0-9-]+\.)+[a-z]{2,63}$/iD')->maxLength(120),
            Textarea::make('value.address')->label('Yayımlanacak adres')->maxLength(220),
            Textarea::make('value.description')->label('Varsayılan meta açıklaması')->maxLength(170)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('value.title')->label('Site'), TextColumn::make('updated_at')->label('Güncelleme')->dateTime('d.m.Y H:i')])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSiteSettings::route('/')];
    }
}
