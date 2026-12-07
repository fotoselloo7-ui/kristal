<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductCategoryResource\Pages\ManageProductCategory;

class ProductCategoryResource extends ContentResource
{
    protected static ?string $slug = 'urun-kategorileri';
    protected static ?string $navigationLabel = 'Ürün Kategorileri';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 51;
    protected static ?string $navigationParentItem = 'Ürün Yönetimi';
    protected const CONTENT_TYPE = 'product-category';

    public static function getPages(): array
    {
        return ['index' => ManageProductCategory::route('/')];
    }
}
