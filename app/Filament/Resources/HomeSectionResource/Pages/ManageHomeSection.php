<?php

namespace App\Filament\Resources\HomeSectionResource\Pages;

use App\Filament\Resources\ContentResource\Pages\ManageContents;
use App\Filament\Resources\HomeSectionResource;

class ManageHomeSection extends ManageContents
{
    protected static string $resource = HomeSectionResource::class;

    public function getExtraBodyAttributes(): array
    {
        return ['class' => 'kristal-home-grid'];
    }
}
