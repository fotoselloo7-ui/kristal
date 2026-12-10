<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoResource\Pages\ManageSeo;
use App\Filament\Resources\Support\SeoFields;
use App\Models\Content;
use App\Support\Site;
use App\Support\SiteSeo;
use App\Support\SiteLanguages;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class SeoResource extends Resource
{
    protected static ?string $model = Content::class;
    protected static ?string $slug = 'seo';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected static ?int $navigationSort = 5;
    protected static ?string $modelLabel = 'SEO kaydı';
    protected static ?string $pluralModelLabel = 'SEO Yönetim Merkezi';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-magnifying-glass';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('type', SiteSeo::types());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('slug')->label('Sayfa URL kısa adı')->required()->maxLength(125)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')
                ->rules([fn (Content $record) => Rule::unique('contents', 'slug')
                    ->where('type', $record->type)->where('locale', $record->locale)->ignore($record)]),
            ...SeoFields::make('meta'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Sayfa')->searchable(),
            TextColumn::make('locale')->label('Dil')->formatStateUsing(fn (string $state) => SiteLanguages::options()[$state] ?? $state),
            TextColumn::make('type')->label('Tür')->formatStateUsing(fn ($state) => config('kristal.types')[$state] ?? $state),
            TextColumn::make('slug')->label('Sayfa yolu')->formatStateUsing(fn (Content $record) =>
                SiteLanguages::path(Site::pathFor($record), $record->locale, SiteLanguages::all()[$record->locale] ?? []))->searchable(),
            TextColumn::make('meta.seo_title')->label('SEO başlığı')->placeholder('Eksik'),
            TextColumn::make('meta.seo_description')->label('Açıklama')->placeholder('Eksik')->limit(55),
            TextColumn::make('meta.noindex')->label('Dizin')->getStateUsing(fn (Content $record) => ($record->meta['noindex'] ?? false) ? 'Kapalı' : 'Açık'),
        ])->filters([
            SelectFilter::make('locale')->label('Dil')->options(fn () => SiteLanguages::options()),
            Filter::make('missing')->label('Başlığı veya açıklaması eksik')->query(fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->whereNull('meta->seo_title')->orWhereNull('meta->seo_description')
                ->orWhere('meta->seo_title', '')->orWhere('meta->seo_description', ''))),
        ])->recordActions([
            EditAction::make()->databaseTransaction()->mutateDataUsing(function (array $data, Content $record): array {
                $data['meta'] = SeoFields::mergeMeta($record->meta ?? [], $data['meta'] ?? []);

                return $data;
            }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSeo::route('/')];
    }
}
