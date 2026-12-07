<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceCategoryResource\Pages\ManageServiceCategory;

class ServiceCategoryResource extends ContentResource
{
    protected static ?string $slug = 'hizmet-kategorileri';
    protected static ?string $navigationLabel = 'Hizmet Kategorileri';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 41;
    protected static ?string $navigationParentItem = 'Hizmet Yönetimi';
    protected const CONTENT_TYPE = 'service-category';

    public static function getPages(): array
    {
        return ['index' => ManageServiceCategory::route('/')];
    }
}
