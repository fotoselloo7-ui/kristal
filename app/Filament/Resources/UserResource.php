<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ManageUsers;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $modelLabel = 'Kullanıcı';
    protected static ?string $pluralModelLabel = 'Kullanıcılar ve Yetkiler';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Ad')->required()->maxLength(100),
            TextInput::make('email')->label('E-posta')->email()->required()->maxLength(254)->unique(ignoreRecord: true),
            TextInput::make('password')->label('Parola')->password()->autocomplete('new-password')->rule(Password::min(12))
                ->hidden(fn (?User $record) => $record?->is(auth()->user()) ?? false)
                ->maxLength(72)->required(fn (string $operation) => $operation === 'create')->dehydrated(fn ($state) => filled($state)),
            Select::make('cms_role')->label('Rol')->options(['editor' => 'Editör', 'viewer' => 'Panel erişimi yok'])
                ->rules(['in:editor,viewer'])->required()->default('editor')->hidden(fn (?User $record) => $record?->is_admin ?? false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Ad')->searchable(),
            TextColumn::make('email')->label('E-posta')->searchable(),
            TextColumn::make('cms_role')->label('Rol')->getStateUsing(fn (User $record) => $record->is_admin ? 'Yönetici' : ($record->cms_role === 'editor' ? 'Editör' : 'Panel erişimi yok')),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
