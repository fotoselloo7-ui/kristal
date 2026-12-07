<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SlideResource\Pages\ManageSlide;

class SlideResource extends ContentResource
{
    protected static ?string $slug = 'slider';
    protected static ?string $navigationLabel = 'Slider Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 20;
    protected const CONTENT_TYPE = 'slide';

    public static function getPages(): array
    {
        return ['index' => ManageSlide::route('/')];
    }
}
