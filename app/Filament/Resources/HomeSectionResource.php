<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeSectionResource\Pages\ManageHomeSection;

class HomeSectionResource extends ContentResource
{
    protected static ?string $slug = 'ana-sayfa';
    protected static ?string $navigationLabel = 'Ana Sayfa Yönetimi';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 10;
    protected const CONTENT_TYPE = 'section';

    public static function getPages(): array
    {
        return ['index' => ManageHomeSection::route('/')];
    }
}
