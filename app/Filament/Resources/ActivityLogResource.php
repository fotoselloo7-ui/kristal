<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;
    protected static ?string $modelLabel = 'İşlem Kaydı';
    protected static ?string $pluralModelLabel = 'İşlem Kayıtları';

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('actor_id')->label('Kullanıcı No'),
            TextColumn::make('event')->label('İşlem')->formatStateUsing(fn (ActivityLog $record) => $record->eventLabel()),
            TextColumn::make('subject_type')->label('Kayıt Türü')->formatStateUsing(fn (ActivityLog $record) => $record->subjectLabel()),
            TextColumn::make('subject_id')->label('Kayıt No'),
            TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i'),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListActivityLogs::route('/')];
    }
}
