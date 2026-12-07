<?php

namespace App\Filament\Resources\SiteRedirectResource\Pages;

use App\Filament\Resources\SiteRedirectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSiteRedirects extends ManageRecords
{
    protected static string $resource = SiteRedirectResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
