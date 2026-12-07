<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatalogResource\Pages\ManageCatalog;

class CatalogResource extends ContentResource
{
    protected static ?string $slug = 'kataloglar';
    protected static ?string $navigationLabel = 'Katalog Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 100;
    protected const CONTENT_TYPE = 'catalog';

    public static function getPages(): array
    {
        return ['index' => ManageCatalog::route('/')];
    }
}
