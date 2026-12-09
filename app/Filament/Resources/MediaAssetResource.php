<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaAssetResource\Pages\ManageMediaAssets;
use App\Models\MediaAsset;
use App\Support\MediaOptimizer;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class MediaAssetResource extends Resource
{
    protected static ?string $model = MediaAsset::class;
    protected static ?string $modelLabel = 'Medya';
    protected static ?string $pluralModelLabel = 'Medya Kütüphanesi';

    public static function upload(string $name): FileUpload
    {
        return FileUpload::make($name)->required()->disk('public')->visibility('public')
            ->acceptedFileTypes(MediaOptimizer::TYPES)->maxSize(10240)->preventFilePathTampering()
            ->saveUploadedFileUsing(MediaOptimizer::store(...));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Medya başlığı')->required()->maxLength(125),
            TextInput::make('alt_text')->label('Alternatif metin')->maxLength(180),
            self::upload('file_path')->label('Görsel veya PDF')
                ->helperText('JPEG, PNG ve WebP görselleri en fazla 1920 piksel uzun kenarla WebP olarak kaydedilir.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->contentGrid(['default' => 1, 'sm' => 2, 'lg' => 3, '2xl' => 4])
            ->defaultSort('id', 'desc')->columns([Stack::make([
            ImageColumn::make('preview')->label('Ön izleme')->disk('public')->visibility('public')
                ->imageHeight('auto')->imageWidth('100%')
                ->state(fn (MediaAsset $record) => $record->isImage() ? $record->file_path : null),
            TextColumn::make('title')->label('Medya başlığı')->searchable()->weight('semibold')->wrap(),
            TextColumn::make('alt_text')->label('Alternatif metin')->limit(100)->wrap(),
            TextColumn::make('size')->label('Boyut')->badge()->color('gray')->state(function (MediaAsset $record): string {
                $disk = Storage::disk('public');
                $kind = $record->isImage() ? 'Görsel' : 'PDF';
                $size = $disk->exists($record->file_path) ? Number::fileSize($disk->size($record->file_path)) : '—';
                return $kind.' · '.$size;
            }),
        ])->space(2)])->recordActions([
            Action::make('open')->label('Dosyayı aç')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (MediaAsset $record) => Storage::disk('public')->url($record->file_path))
                ->openUrlInNewTab(),
            EditAction::make()->databaseTransaction(),
            DeleteAction::make()->databaseTransaction(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMediaAssets::route('/')];
    }
}
