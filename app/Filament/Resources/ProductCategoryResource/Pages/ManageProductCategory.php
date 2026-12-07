<?php

namespace App\Filament\Resources\ProductCategoryResource\Pages;

use App\Filament\Resources\ContentResource\Pages\ManageContents;
use App\Filament\Resources\ProductCategoryResource;

class ManageProductCategory extends ManageContents
{
    protected static string $resource = ProductCategoryResource::class;
}
