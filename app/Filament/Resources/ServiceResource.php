<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages\ManageService;

class ServiceResource extends ContentResource
{
    protected static ?string $slug = 'hizmetler';
    protected static ?string $navigationLabel = 'Hizmet Yönetimi';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 40;
    protected const CONTENT_TYPE = 'service';

    public static function getPages(): array
    {
        return ['index' => ManageService::route('/')];
    }
}
