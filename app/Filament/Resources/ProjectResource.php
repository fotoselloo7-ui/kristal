<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages\ManageProject;

class ProjectResource extends ContentResource
{
    protected static ?string $slug = 'projeler';
    protected static ?string $navigationLabel = 'Proje Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'İçerik';
    protected static ?int $navigationSort = 70;
    protected const CONTENT_TYPE = 'project';

    public static function getPages(): array
    {
        return ['index' => ManageProject::route('/')];
    }
}
