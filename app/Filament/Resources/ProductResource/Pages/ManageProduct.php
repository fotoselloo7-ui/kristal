<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ContentResource\Pages\ManageContents;
use App\Filament\Resources\ProductResource;

class ManageProduct extends ManageContents
{
    protected static string $resource = ProductResource::class;
}
