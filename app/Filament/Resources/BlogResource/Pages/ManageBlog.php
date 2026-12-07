<?php

namespace App\Filament\Resources\BlogResource\Pages;

use App\Filament\Resources\ContentResource\Pages\ManageContents;
use App\Filament\Resources\BlogResource;

class ManageBlog extends ManageContents
{
    protected static string $resource = BlogResource::class;
}
