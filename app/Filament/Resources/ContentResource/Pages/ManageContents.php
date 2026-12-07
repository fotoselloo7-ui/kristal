<?php

namespace App\Filament\Resources\ContentResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

abstract class ManageContents extends ManageRecords
{
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Yeni kayıt')->databaseTransaction()->mutateDataUsing(function (array $data): array {
                $resource = static::getResource();
                $data['type'] = $resource::contentType();
                $data['locale'] = $resource::usesFixedStructure() ? 'tr' : ($data['locale'] ?? 'tr');

                return $data;
            }),
        ];
    }
}
