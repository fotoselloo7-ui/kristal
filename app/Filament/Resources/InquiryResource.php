<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageInquiries;
use App\Models\Inquiry;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;
    protected static ?string $modelLabel = 'Talep';
    protected static ?string $pluralModelLabel = 'Teklif ve Mesajlar';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Gönderen')->disabled(),
            TextInput::make('company')->label('Firma')->disabled(),
            TextInput::make('email')->label('E-posta')->disabled(),
            TextInput::make('phone')->label('Telefon')->disabled(),
            TextInput::make('subject')->label('Konu')->disabled(),
            Textarea::make('message')->label('Mesaj')->disabled()->columnSpanFull(),
            Select::make('status')->label('Durum')->options(Inquiry::STATUSES)->required()->rules(['in:new,in_progress,closed']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Gönderen')->searchable(),
            TextColumn::make('kind')->label('Tür')->formatStateUsing(fn ($state) => $state === 'quote' ? 'Teklif' : 'Mesaj'),
            TextColumn::make('subject')->label('Konu')->limit(60),
            TextColumn::make('status')->label('Durum')->badge()->formatStateUsing(fn ($state) => Inquiry::STATUSES[$state] ?? $state),
            TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i'),
        ])->defaultSort('created_at', 'desc')->filters([
            SelectFilter::make('kind')->label('Tür')->options(['quote' => 'Teklif', 'message' => 'Mesaj']),
            SelectFilter::make('status')->label('Durum')->options(Inquiry::STATUSES),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInquiries::route('/')];
    }
}
