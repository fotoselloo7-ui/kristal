<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteRedirectResource\Pages\ManageSiteRedirects;
use App\Models\SiteRedirect;
use App\Support\Site;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteRedirectResource extends Resource
{
    protected static ?string $model = SiteRedirect::class;
    protected static ?string $modelLabel = '301 Yönlendirmesi';
    protected static ?string $pluralModelLabel = '301 Yönlendirmeleri';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected static ?string $navigationParentItem = 'SEO Yönetim Merkezi';

    public static function form(Schema $schema): Schema
    {
        $paths = fn () => (new Site())->publicPaths()->mapWithKeys(fn ($path) => [$path => $path])->all();

        return $schema->components([
            TextInput::make('source')->label('Eski yol')->required()->unique(ignoreRecord: true)->maxLength(190)
                ->regex('~^/[a-z0-9-]+(?:/[a-z0-9-]+)*$~D')->different('destination')
                ->rules([fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    if ((new Site())->publicPaths()->contains($value) || preg_match('~^/(?:admin|kurulum|onizleme|storage|site|up|livewire)(?:/|$)~', $value)) {
                        $fail('Bu yol kullanımda veya sistem tarafından ayrılmıştır.');
                    }
                }]),
            Select::make('destination')->label('Yayımlanmış hedef')->searchable()->options($paths)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('source')->label('Eski yol')->searchable(), TextColumn::make('destination')->label('Hedef')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageSiteRedirects::route('/')];
    }
}
