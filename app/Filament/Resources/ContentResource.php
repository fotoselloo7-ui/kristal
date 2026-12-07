<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContentResource\Pages\ManageContents;
use App\Models\Content;
use App\Models\MediaAsset;
use App\Support\Site;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ContentResource extends Resource
{
    protected static ?string $model = Content::class;
    protected static ?string $modelLabel = 'İçerik';
    protected static ?string $pluralModelLabel = 'İçerikler';

    public static function form(Schema $schema): Schema
    {
        $hasPublicPage = fn (Get $get): bool => array_key_exists($get('type') ?? '', config('kristal.collections'));
        $hasVisual = fn (Get $get): bool => ! in_array($get('type'), ['benefit', 'menu'], true);
        $hasButton = fn (Get $get): bool => in_array($get('type'), ['section', 'slide', 'menu'], true);
        $linkRule = fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
            if (! Site::internalPath($value)) {
                $fail('Site içi bir yol girin. Örnek /hizmetler');
            }
        };

        return $schema->components([
            Section::make('İçerik')->columns(2)->schema([
                Select::make('type')->label('Tür')->options(config('kristal.types'))->required()->live()
                    ->rules(['in:'.implode(',', array_keys(config('kristal.types')))])
                    ->disabledOn('edit'),
                Select::make('locale')->label('Dil')->options(config('kristal.locales'))->required()->default('tr')
                    ->rules(['in:tr,en'])->live()->disabledOn('edit'),
                Select::make('status')->label('Durum')
                    ->options(fn (Get $get, ?Content $record) => ($record?->locale ?? $get('locale')) === 'en'
                        ? ['draft' => 'Taslak / gizli'] : ['draft' => 'Taslak / gizli', 'published' => 'Yayında'])
                    ->required()->default('draft')->rules(['in:draft,published']),
                TextInput::make('title')->label('Başlık')->required()->maxLength(125),
                TextInput::make('slug')->label('URL kısa adı')->required()->maxLength(125)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')
                    ->rules([
                        fn (Get $get, ?Content $record) => Rule::unique('contents', 'slug')
                            ->where('type', $record?->type ?? $get('type'))->where('locale', $record?->locale ?? $get('locale'))->ignore($record),
                        fn (Get $get) => fn (string $attribute, mixed $value, Closure $fail) =>
                            $get('type') === 'section' && ! in_array($value, config('kristal.sections'), true)
                                ? $fail('İzin verilen bölüm adları: '.implode(', ', config('kristal.sections'))) : null,
                    ]),
                TextInput::make('sort_order')->label('Sıra')->integer()->minValue(0)->maxValue(10000)->default(0)->required(),
                DateTimePicker::make('published_at')->label('Yayın zamanı')->seconds(false)->timezone('Europe/Istanbul'),
                TextInput::make('meta.subtitle')->label('İkinci satır')->maxLength(125)
                    ->visible(fn (Get $get) => in_array($get('type'), ['benefit', 'service', 'product', 'application', 'reference'], true)),
                Toggle::make('meta.featured')->label('Ana sayfada göster')->visible(fn (Get $get) => in_array($get('type'), ['service', 'product', 'application', 'reference'], true)),
                Textarea::make('excerpt')->label('Kısa açıklama')->maxLength(500)->columnSpanFull(),
                Textarea::make('body')->label('İçerik metni')->maxLength(35000)->rows(5)->columnSpanFull()->visible($hasPublicPage),
                Select::make('meta.category')->label('Kategori')
                    ->options(fn (Get $get): array => Content::where('type', $get('type').'-category')->where('locale', 'tr')->pluck('title', 'slug')->all())
                    ->visible(fn (Get $get) => in_array($get('type'), ['service', 'product'], true)),
            ]),
            Section::make('Ana sayfa ve bağlantılar')->columns(2)->visible(fn (Get $get) => in_array($get('type'), ['section', 'slide', 'menu', 'benefit'], true))->schema([
                TextInput::make('meta.kicker')->label('Üst başlık')->maxLength(90)->visible(fn (Get $get) => in_array($get('type'), ['section', 'slide'], true)),
                TextInput::make('meta.accent')->label('Turkuaz başlık satırı')->maxLength(85)->visible(fn (Get $get) => $get('type') === 'slide'),
                TextInput::make('meta.button')->label('Buton metni')->maxLength(30)->visible(fn (Get $get) => in_array($get('type'), ['section', 'slide'], true)),
                TextInput::make('meta.link')->label('Hedef sayfa')->maxLength(170)->rules([$linkRule])->required(fn (Get $get) => $get('type') === 'menu')->visible($hasButton),
                TextInput::make('meta.secondary_button')->label('İkinci buton metni')->maxLength(30)->visible(fn (Get $get) => $get('type') === 'slide'),
                TextInput::make('meta.secondary_link')->label('İkinci buton hedefi')->maxLength(170)->rules([$linkRule])->visible(fn (Get $get) => $get('type') === 'slide'),
                Select::make('meta.placement')->label('Avantajın konumu')->options(['benefits' => 'Avantaj şeridi', 'about' => 'Kurumsal alan'])->rules(['in:benefits,about'])->required()->visible(fn (Get $get) => $get('type') === 'benefit'),
            ]),
            Section::make('Görseller')->columns(2)->schema([
                Select::make('cover_path')->label('Hazır görsel')
                    ->options(fn (): array => collect(File::glob(public_path('site/images/*.webp')))
                        ->mapWithKeys(fn ($file) => ['site/images/'.basename($file) => basename($file, '.webp')])->all())
                    ->visible($hasVisual),
                static::image('meta.cover_upload', 'Kapak yükle')->visible($hasVisual),
                Select::make('meta.library_cover')->label('Medya kitaplığından kapak')->searchable()
                    ->options(fn (): array => MediaAsset::where(fn ($query) => $query->where('file_path', 'like', '%.webp')
                        ->orWhere('file_path', 'like', '%.jpg')->orWhere('file_path', 'like', '%.jpeg')
                        ->orWhere('file_path', 'like', '%.png'))->orderBy('title')->pluck('title', 'id')->all())
                    ->visible($hasVisual),
                TextInput::make('meta.alt')->label('Görsel alternatif metni')->maxLength(180)->visible($hasVisual),
                Toggle::make('meta.illustrative')->label('Temsili görsel')->visible($hasVisual),
                Select::make('meta.icon')->label('İkon')->options(array_combine(config('kristal.icons'), config('kristal.icons')))
                    ->rules(['in:'.implode(',', config('kristal.icons'))])
                    ->visible(fn (Get $get) => in_array($get('type'), ['benefit', 'service', 'application', 'reference'], true)),
                Repeater::make('meta.gallery')->label('Galeri')->defaultItems(0)->maxItems(12)->columnSpanFull()->visible($hasPublicPage)->schema([
                    static::image('file', 'Görsel')->required(),
                    TextInput::make('alt')->label('Alternatif metin')->required()->maxLength(180),
                ]),
            ]),
            Section::make('Sayfa ayrıntıları')->columns(2)->visible($hasPublicPage)->schema([
                Repeater::make('meta.blocks')->label('Metin bölümleri')->defaultItems(0)->maxItems(12)->columnSpanFull()->schema([
                    TextInput::make('heading')->label('Başlık')->required()->maxLength(125),
                    Textarea::make('text')->label('Metin')->required()->maxLength(6000),
                ]),
                Repeater::make('meta.specs')->label('Teknik tablo')->defaultItems(0)->maxItems(30)->columnSpanFull()->visible(fn (Get $get) => $get('type') === 'product')->schema([
                    TextInput::make('name')->label('Özellik')->required()->maxLength(125),
                    TextInput::make('value')->label('Değer')->required()->maxLength(255),
                ]),
                FileUpload::make('meta.pdf')->label('PDF')->disk('public')->directory('cms/documents')->visibility('public')
                    ->acceptedFileTypes(['application/pdf'])->maxSize(10240)->preventFilePathTampering(),
                TextInput::make('meta.video')->label('Video adresi')->url()->regex('~^https://~')->maxLength(255),
                Select::make('meta.related')->label('İlgili içerikler')->multiple()->searchable()->maxItems(8)
                    ->options(fn (?Content $record): array => Content::whereIn('type', array_keys(config('kristal.collections')))
                        ->where('locale', 'tr')->when($record, fn ($query) => $query->whereKeyNot($record->id))->orderBy('title')->pluck('title', 'id')->all()),
                Repeater::make('meta.faq')->label('Sık sorulan sorular')->defaultItems(0)->maxItems(14)->columnSpanFull()->schema([
                    TextInput::make('question')->label('Soru')->required()->maxLength(200),
                    Textarea::make('answer')->label('Yanıt')->required()->maxLength(2000),
                ]),
            ]),
            Section::make('SEO')->columns(2)->visible($hasPublicPage)->schema([
                TextInput::make('meta.seo_title')->label('SEO başlığı')->maxLength(70),
                Textarea::make('meta.seo_description')->label('Meta açıklaması')->maxLength(170),
                static::image('meta.og_image', 'Paylaşım görseli (1200 × 630 önerilir)'),
            ]),
        ]);
    }

    private static function image(string $key, string $label): FileUpload
    {
        return FileUpload::make($key)->label($label)->disk('public')->directory('cms/images')->visibility('public')
            ->image()->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])->maxSize(5120)
            ->imagePreviewHeight('110')->preventFilePathTampering();
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Başlık')->searchable()->sortable(),
            TextColumn::make('type')->label('Tür')->formatStateUsing(fn ($state) => config('kristal.types')[$state] ?? $state),
            TextColumn::make('locale')->label('Dil')->formatStateUsing(fn ($state) => config('kristal.locales')[$state] ?? $state),
            TextColumn::make('status')->label('Durum')->badge()->formatStateUsing(fn ($state) => $state === 'published' ? 'Yayında' : 'Taslak'),
            TextColumn::make('sort_order')->label('Sıra')->sortable(),
        ])->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('type')->label('Tür')->options(config('kristal.types')),
                SelectFilter::make('locale')->label('Dil')->options(config('kristal.locales')),
                SelectFilter::make('status')->label('Durum')->options(['draft' => 'Taslak', 'published' => 'Yayında']),
            ])->recordActions([
                Action::make('preview')->label('Ön izle')->url(fn (Content $record) => route('content.preview', $record))
                    ->openUrlInNewTab()->visible(fn (Content $record) => array_key_exists($record->type, config('kristal.collections'))),
                EditAction::make()->mutateDataUsing(fn (array $data, Content $record) => static::keepHiddenMeta($data, $record)),
                DeleteAction::make(),
            ]);
    }

    private static function keepHiddenMeta(array $data, Content $record): array
    {
        $data['meta'] = array_replace($record->meta ?? [], $data['meta'] ?? []);

        return $data;
    }

    public static function getPages(): array
    {
        return ['index' => ManageContents::route('/')];
    }
}
