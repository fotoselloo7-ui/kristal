<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages\ManageMenu;

class MenuResource extends ContentResource
{
    protected static ?string $slug = 'menuler';
    protected static ?string $navigationLabel = 'Menü Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected static ?int $navigationSort = 10;
    protected const CONTENT_TYPE = 'menu';

    public static function getPages(): array
    {
        return ['index' => ManageMenu::route('/')];
    }
}
