<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferenceResource\Pages\ManageReference;

class ReferenceResource extends ContentResource
{
    protected static ?string $slug = 'referanslar';
    protected static ?string $navigationLabel = 'Referans Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 80;
    protected const CONTENT_TYPE = 'reference';

    public static function getPages(): array
    {
        return ['index' => ManageReference::route('/')];
    }
}
