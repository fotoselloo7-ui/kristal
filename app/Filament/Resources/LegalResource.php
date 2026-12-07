<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LegalResource\Pages\ManageLegal;

class LegalResource extends ContentResource
{
    protected static ?string $slug = 'yasal-sayfalar';
    protected static ?string $navigationLabel = 'Yasal Sayfalar';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 31;
    protected static ?string $navigationParentItem = 'Kurumsal Sayfalar';
    protected const CONTENT_TYPE = 'legal';

    public static function getPages(): array
    {
        return ['index' => ManageLegal::route('/')];
    }
}
