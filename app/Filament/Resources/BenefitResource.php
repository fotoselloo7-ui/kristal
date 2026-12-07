<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BenefitResource\Pages\ManageBenefit;

class BenefitResource extends ContentResource
{
    protected static ?string $slug = 'avantajlar';
    protected static ?string $navigationLabel = 'Avantajlar';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 11;
    protected static ?string $navigationParentItem = 'Ana Sayfa Yönetimi';
    protected const CONTENT_TYPE = 'benefit';

    public static function getPages(): array
    {
        return ['index' => ManageBenefit::route('/')];
    }
}
