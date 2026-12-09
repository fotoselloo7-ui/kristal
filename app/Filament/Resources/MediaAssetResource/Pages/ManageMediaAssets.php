<?php

namespace App\Filament\Resources\MediaAssetResource\Pages;

use App\Filament\Resources\MediaAssetResource;
use App\Models\MediaAsset;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Str;

class ManageMediaAssets extends ManageRecords
{
    protected static string $resource = MediaAssetResource::class;

    public function getExtraBodyAttributes(): array
    {
        return ['class' => 'kristal-media-grid'];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Medya ekle')->databaseTransaction(),
            Action::make('batchUpload')->label('Çoklu yükle')->authorize('create', MediaAsset::class)
                ->schema([
                    MediaAssetResource::upload('files')->label('Görseller veya PDF dosyaları')
                        ->multiple()->maxFiles(12)->storeFileNamesIn('names'),
                ])
                ->databaseTransaction()
                ->successNotificationTitle('Dosyalar kütüphaneye eklendi.')
                ->action(function (array $data, Action $action): void {
                    foreach ($data['files'] as $file) {
                        $name = $data['names'][$file] ?? basename($file);
                        MediaAsset::create([
                            'file_path' => $file,
                            'title' => Str::limit(pathinfo($name, PATHINFO_FILENAME), 125, ''),
                        ]);
                    }
                    $action->success();
                }),
        ];
    }
}
