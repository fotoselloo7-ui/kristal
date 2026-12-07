<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages\ManageApplication;

class ApplicationResource extends ContentResource
{
    protected static ?string $slug = 'uygulama-alanlari';
    protected static ?string $navigationLabel = 'Uygulama Alanları';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 60;
    protected const CONTENT_TYPE = 'application';

    public static function getPages(): array
    {
        return ['index' => ManageApplication::route('/')];
    }
}
