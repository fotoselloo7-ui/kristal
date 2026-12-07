<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages\ManageProduct;

class ProductResource extends ContentResource
{
    protected static ?string $slug = 'urunler';
    protected static ?string $navigationLabel = 'Ürün Yönetimi';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cube';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 50;
    protected const CONTENT_TYPE = 'product';

    public static function getPages(): array
    {
        return ['index' => ManageProduct::route('/')];
    }
}
