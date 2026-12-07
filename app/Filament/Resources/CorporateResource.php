<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CorporateResource\Pages\ManageCorporate;

class CorporateResource extends ContentResource
{
    protected static ?string $slug = 'kurumsal-sayfalar';
    protected static ?string $navigationLabel = 'Kurumsal Sayfalar';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-office';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 30;
    protected const CONTENT_TYPE = 'page';

    public static function getPages(): array
    {
        return ['index' => ManageCorporate::route('/')];
    }
}
