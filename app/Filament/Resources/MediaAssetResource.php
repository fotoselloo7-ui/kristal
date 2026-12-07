<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaAssetResource\Pages\ManageMediaAssets;
use App\Models\MediaAsset;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class MediaAssetResource extends Resource
{
    protected static ?string $model = MediaAsset::class;
    protected static ?string $modelLabel = 'Medya';
    protected static ?string $pluralModelLabel = 'Medya Kitaplığı';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Medya başlığı')->required()->maxLength(125),
            TextInput::make('alt_text')->label('Alternatif metin')->maxLength(180),
            FileUpload::make('file_path')->label('Görsel veya PDF')->required()->disk('public')->directory('cms/library')
                ->visibility('public')->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png', 'application/pdf'])
                ->maxSize(10240)->preventFilePathTampering(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Medya başlığı')->searchable(),
            TextColumn::make('alt_text')->label('Alternatif metin'),
        ])->recordActions([
            Action::make('open')->label('Dosyayı aç')->url(fn (MediaAsset $asset) => Storage::disk('public')->url($asset->file_path))
                ->openUrlInNewTab(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMediaAssets::route('/')];
    }
}
