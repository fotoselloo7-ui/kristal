<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Support\SeoFields;
use App\Models\Content;
use App\Models\MediaAsset;
use App\Support\MediaOptimizer;
use App\Support\Site;
use App\Support\SiteLanguages;
use App\Support\SiteSeo;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

abstract class ContentResource extends Resource
{
    protected static ?string $model = Content::class;
    protected static ?string $modelLabel = 'İçerik';
    protected static ?string $recordTitleAttribute = 'title';
    protected const CONTENT_TYPE = '';

    public static function contentType(): string
    {
        return static::CONTENT_TYPE;
    }

    public static function getPluralModelLabel(): string
    {
        return static::$navigationLabel ?? 'İçerikler';
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->where('type', static::contentType());

        return $query;
    }

    public static function usesFixedStructure(): bool
    {
        return in_array(static::contentType(), ['section', 'slide', 'benefit', 'menu'], true);
    }

    public static function getGlobalSearchResultUrl(Model $record): ?string
    {
        return static::canEdit($record)
            ? static::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $record->getKey()])
            : null;
    }

    public static function getGlobalSearchResultsLimit(): int
    {
        return 4;
    }

    public static function form(Schema $schema): Schema
    {
        $type = static::contentType();
        $hasPublicPage = array_key_exists($type, config('kristal.collections'));
        $hasVisual = ! in_array($type, ['benefit', 'menu'], true);
        $hasButton = in_array($type, ['section', 'slide', 'menu'], true);
        $rich = in_array($type, ['post', 'service', 'product', 'application'], true);
        $linkRule = fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
            if (! Site::internalPath($value)) {
                $fail('Site içi bir yol girin. Örnek /hizmetler');
            }
        };

        [$content, $links, $images, $details, $editorial, $seo] = [
            Section::make('İçerik')->columns(2)->schema([
                Select::make('locale')->label('Dil')->options(fn () => SiteLanguages::options())->required()->default('tr')
                    ->live()->disabledOn('edit'),
                Select::make('status')->label('Durum')
                    ->options(['draft' => 'Taslak / gizli', 'published' => 'Yayında'])
                    ->required()->default('draft')->rules(['in:draft,published']),
                TextInput::make('title')->label('Başlık')->required()->maxLength(125),
                TextInput::make('slug')->label('URL kısa adı')->required()->maxLength(125)
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->disabled(fn (string $operation): bool => $type === 'section' && $operation === 'edit')
                    ->rules([
                        fn (Get $get, ?Content $record) => Rule::unique('contents', 'slug')
                            ->where('type', $type)->where('locale', $record?->locale ?? $get('locale') ?? 'tr')->ignore($record),
                        fn () => fn (string $attribute, mixed $value, Closure $fail) =>
                            $type === 'section' && ! in_array($value, config('kristal.sections'), true)
                                ? $fail('İzin verilen bölüm adları: '.implode(', ', config('kristal.sections'))) : null,
                    ]),
                TextInput::make('sort_order')->label('Sıra')->integer()->minValue(0)->maxValue(10000)->default(0)->required(),
                DateTimePicker::make('published_at')->label('Yayın zamanı')->seconds(false)->timezone('Europe/Istanbul'),
                TextInput::make('meta.author')->label('Yazar')->maxLength(125)->visible($type === 'post'),
                TextInput::make('meta.blog_category')->label('Blog kategorisi')->maxLength(90)->visible($type === 'post'),
                TextInput::make('meta.subtitle')->label('İkinci satır')->maxLength(125)
                    ->visible(in_array($type, ['benefit', 'service', 'product', 'application', 'reference'], true)),
                Toggle::make('meta.featured')->label('Ana sayfada göster')->visible(in_array($type, ['service', 'product', 'application', 'reference'], true)),
                Textarea::make('excerpt')->label('Kısa açıklama')->maxLength(500)->columnSpanFull(),
                Textarea::make('body')->label('İçerik metni')->maxLength(35000)->rows(5)->columnSpanFull()->visible($hasPublicPage),
                Select::make('meta.category')->label('Kategori')
                    ->options(fn (Get $get, ?Content $record): array => Content::where('type', $type.'-category')
                        ->where('locale', $record?->locale ?? $get('locale') ?? 'tr')->pluck('title', 'slug')->all())
                    ->visible(in_array($type, ['service', 'product'], true)),
                Select::make('meta.parent')->label('Üst ürün (alt sekme olarak göster)')->searchable()
                    ->options(fn (Get $get, ?Content $record): array => Content::where('type', 'product')
                        ->where('locale', $record?->locale ?? $get('locale') ?? 'tr')
                        ->when($record, fn ($query) => $query->whereKeyNot($record->id))
                        ->get()->filter(fn (Content $item) => blank($item->meta['parent'] ?? null))->pluck('title', 'slug')->all())
                    ->visible($type === 'product'),
                Toggle::make('meta.own_menu')->label('Ayrı menü bölümü (ürünleri "Ürünler" listesinde göstermez)')
                    ->visible($type === 'product-category'),
                Select::make('meta.translation_of')->label('Türkçe kaynak sayfa')->searchable()
                    ->visible(fn (Get $get, ?Content $record) => in_array($type, SiteSeo::types(), true) && ($record?->locale ?? $get('locale') ?? 'tr') !== 'tr')
                    ->options(function (Get $get, ?Content $record) use ($type): array {
                        $taken = Content::where('type', $type)->where('locale', $record?->locale ?? $get('locale'))
                            ->when($record, fn ($query) => $query->whereKeyNot($record->id))->pluck('meta')
                            ->map(fn ($meta) => $meta['translation_of'] ?? null)->filter();

                        return Content::where('type', $type)->where('locale', 'tr')->whereNotIn('id', $taken)
                            ->orderBy('title')->pluck('title', 'id')->all();
                    }),
            ]),
            Section::make('Ana sayfa ve bağlantılar')->columns(2)->visible(static::usesFixedStructure())->schema([
                TextInput::make('meta.kicker')->label('Üst başlık')->maxLength(90)->visible(in_array($type, ['section', 'slide'], true)),
                Toggle::make('meta.shared_title')->label('Bu başlığı slaytlarda kullan')
                    ->visible(fn (Get $get): bool => $type === 'section' && $get('slug') === 'hero'),
                Toggle::make('meta.show_section_button')->label('Hizmet bölümünün butonunu göster')
                    ->default(true)
                    ->visible(fn (Get $get): bool => $type === 'section' && $get('slug') === 'services'),
                TextInput::make('meta.post_limit')->label('Gösterilecek blog yazısı sayısı')->integer()->minValue(1)->maxValue(12)->default(3)
                    ->visible(fn (Get $get): bool => $type === 'section' && $get('slug') === 'blog'),
                TextInput::make('meta.accent')->label('Turkuaz başlık satırı')->maxLength(85)->visible($type === 'slide'),
                TextInput::make('meta.button')->label('Buton metni')->maxLength(30)->visible(in_array($type, ['section', 'slide'], true)),
                TextInput::make('meta.link')->label('Hedef sayfa')->maxLength(170)->rules([$linkRule])->required($type === 'menu')->visible($hasButton),
                TextInput::make('meta.secondary_button')->label('İkinci buton metni')->maxLength(30)->visible($type === 'slide'),
                TextInput::make('meta.secondary_link')->label('İkinci buton hedefi')->maxLength(170)->rules([$linkRule])->visible($type === 'slide'),
                Select::make('meta.placement')->label('Avantajın konumu')->options(['benefits' => 'Avantaj şeridi', 'about' => 'Kurumsal alan'])->rules(['in:benefits,about'])->required()->visible($type === 'benefit'),
            ]),
            Section::make('Görseller')->columns(2)->visible($hasVisual || $type === 'benefit')->schema([
                Select::make('cover_path')->label('Hazır görsel')
                    ->options(fn (): array => collect([
                        ...File::glob(public_path('site/images/*.webp')),
                        ...($type === 'post' ? File::glob(public_path('site/images/blog/*-kapak.webp')) : []),
                    ])
                        ->filter(fn (string $file) => $type !== 'post' || MediaOptimizer::isBlogCover($file))
                        ->mapWithKeys(fn ($file) => [str_replace('\\', '/', substr($file, strlen(public_path()) + 1)) => basename($file, '.webp')])->all())
                    ->visible($hasVisual),
                static::image('meta.cover_upload', 'Kapak yükle')
                    ->when($type === 'post', fn (FileUpload $field) => $field->saveUploadedFileUsing(MediaOptimizer::storeBlogCover(...))
                        ->helperText('Kapak 1280 × 720 WebP olarak kaydedilir.'))
                    ->visible($hasVisual),
                Select::make('meta.library_cover')->label('Medya kütüphanesinden kapak')->searchable()
                    ->options(fn (): array => $type === 'post' ? static::blogCoverOptions() : MediaAsset::imageOptions())
                    ->visible($hasVisual),
                TextInput::make('meta.alt')->label('Görsel alternatif metni')->maxLength(180)->visible($hasVisual),
                Select::make('meta.icon')->label('İkon')->options(array_combine(config('kristal.icons'), config('kristal.icons')))
                    ->rules(['in:'.implode(',', config('kristal.icons'))])
                    ->visible(in_array($type, ['benefit', 'service', 'application', 'reference'], true)),
                Repeater::make('meta.gallery')->label('Galeri')->defaultItems(0)->maxItems(12)->columnSpanFull()->visible($hasPublicPage)->schema([
                    Select::make('media_id')->label('Kütüphaneden görsel')->searchable()
                        ->options(fn (): array => MediaAsset::imageOptions())->live(),
                    static::image('file', 'Görsel yükle')->required(fn (Get $get): bool => blank($get('media_id'))),
                    TextInput::make('alt')->label('Alternatif metin')->required(fn (Get $get): bool => blank($get('media_id')))->maxLength(180),
                ]),
            ]),
            Section::make('Sayfa ayrıntıları')->columns(2)->visible($hasPublicPage)->schema([
                Repeater::make('meta.blocks')->label('Metin bölümleri')->defaultItems(0)->maxItems(12)->columnSpanFull()->schema([
                    TextInput::make('heading')->label('Başlık')->required()->maxLength(125),
                    Textarea::make('text')->label('Metin')->required()->maxLength(6000),
                    Select::make('media_id')->label('Metin içi görsel')->searchable()
                        ->options(fn (): array => static::blogCoverOptions())->visible($rich),
                    TextInput::make('image_alt')->label('Metin içi görsel ALT metni')->maxLength(180)->visible($rich),
                    // Bundled artwork path and table position set by the content import; kept when the page is saved.
                    Hidden::make('illustration'),
                    Hidden::make('table'),
                    Repeater::make('subsections')->label('Alt başlıklar')->defaultItems(0)->maxItems(8)->visible($rich)->schema([
                        TextInput::make('heading')->label('Alt başlık')->required()->maxLength(125),
                        Textarea::make('text')->label('Metin')->required()->maxLength(6000),
                    ]),
                ]),
                Repeater::make('meta.specs')->label('Teknik tablo')->defaultItems(0)->maxItems(30)->columnSpanFull()->visible($type === 'product')->schema([
                    TextInput::make('name')->label('Özellik')->required()->maxLength(125),
                    TextInput::make('value')->label('Değer')->required()->maxLength(255),
                ]),
                FileUpload::make('meta.pdf')->label('PDF')->disk('public')->directory('cms/documents')->visibility('public')
                    ->acceptedFileTypes(['application/pdf'])->maxSize(10240)->preventFilePathTampering(),
                TextInput::make('meta.video')->label('Video adresi')->url()->regex('~^https://~')->maxLength(255),
                Select::make('meta.related')->label('İlgili içerikler')->multiple()->searchable()->maxItems(8)
                    ->options(fn (Get $get, ?Content $record): array => Content::whereIn('type', $type === 'post' ? ['post', 'service', 'product', 'application'] : array_keys(config('kristal.collections')))
                        ->where('locale', $record?->locale ?? $get('locale') ?? 'tr')
                        ->when($record, fn ($query) => $query->whereKeyNot($record->id))->orderBy('title')->pluck('title', 'id')->all()),
                Repeater::make('meta.faq')->label('Sık sorulan sorular')->defaultItems(0)->maxItems(14)->columnSpanFull()->schema([
                    TextInput::make('question')->label('Soru')->required()->maxLength(200),
                    Textarea::make('answer')->label('Yanıt')->required()->maxLength(2000),
                ]),
            ]),
            Section::make('Kaynaklar ve karşılaştırma tablosu')->visible($rich)->schema([
                Repeater::make('meta.sources')->label('Teknik kaynaklar')->columns(2)->defaultItems(0)->maxItems(12)->schema([
                    TextInput::make('label')->label('Kaynak adı')->required()->maxLength(180),
                    TextInput::make('url')->label('HTTPS adresi')->url()->regex('~^https://~i')->maxLength(750)->required(),
                ]),
                Section::make('Karşılaştırma tablosu')->columns(3)->schema([
                    TextInput::make('meta.comparison.header.item')->label('1. sütun başlığı')->maxLength(100),
                    TextInput::make('meta.comparison.header.method')->label('2. sütun başlığı')->maxLength(100),
                    TextInput::make('meta.comparison.header.check')->label('3. sütun başlığı')->maxLength(100),
                    Repeater::make('meta.comparison.rows')->label('Tablo satırları')->columns(3)->defaultItems(0)->maxItems(12)->columnSpanFull()->schema([
                        TextInput::make('item')->label('1. sütun')->required()->maxLength(150),
                        TextInput::make('method')->label('2. sütun')->required()->maxLength(300),
                        TextInput::make('check')->label('3. sütun')->required()->maxLength(300),
                    ]),
                ]),
            ]),
            Section::make('SEO')->columns(2)->visible($hasPublicPage || str_ends_with($type, '-category'))
                ->schema([
                    ...SeoFields::make('meta'),
                    TextInput::make('meta.focus_keyword')->label('Odak anahtar kelime')->maxLength(100),
                    Select::make('meta.search_intent')->label('Arama niyeti')->options([
                        'informational' => 'Bilgi edinme', 'commercial' => 'Ticari araştırma', 'transactional' => 'Teklif alma', 'navigational' => 'Marka veya sayfa arama',
                    ]),
                    TagsInput::make('meta.secondary_keywords')->label('İkincil anahtar kelimeler')->rules(['array', 'max:12'])
                        ->nestedRecursiveRules(['string', 'max:100']),
                    TagsInput::make('meta.long_tail_keywords')->label('Uzun kuyruklu anahtar kelimeler')->rules(['array', 'max:12'])
                        ->nestedRecursiveRules(['string', 'max:150'])->visible($type === 'post'),
                    TextInput::make('meta.og_title')->label('Open Graph başlığı')->maxLength(100),
                    Textarea::make('meta.og_description')->label('Open Graph açıklaması')->maxLength(190),
                    TextInput::make('meta.og_alt')->label('Open Graph görseli ALT metni')->maxLength(180),
                    View::make('filament.seo-preview')->columnSpanFull(),
                ]),
        ];

        return $schema->components([
            Tabs::make('İçerik alanları')->columnSpanFull()->tabs([
                Tab::make('İçerik')->icon('heroicon-o-document-text')->schema([$content]),
                Tab::make('Yerleşim')->icon('heroicon-o-link')->visible(static::usesFixedStructure())->schema([$links]),
                Tab::make('Görseller')->icon('heroicon-o-photo')->visible($hasVisual || $type === 'benefit')->schema([$images]),
                Tab::make('Ayrıntılar')->icon('heroicon-o-list-bullet')->visible($hasPublicPage)->schema([$details]),
                Tab::make('Kaynaklar')->icon('heroicon-o-book-open')->visible($rich)->schema([$editorial]),
                Tab::make('SEO')->icon('heroicon-o-magnifying-glass')->visible($hasPublicPage || str_ends_with($type, '-category'))->schema([$seo]),
            ]),
        ]);
    }

    private static function image(string $key, string $label): FileUpload
    {
        return FileUpload::make($key)->label($label)->disk('public')->directory('cms/images')->visibility('public')
            ->image()->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])->maxSize(5120)
            ->imagePreviewHeight('110')->preventFilePathTampering();
    }

    private static function blogCoverOptions(): array
    {
        $options = MediaAsset::imageOptions();
        $disk = Storage::disk('public');

        return MediaAsset::whereKey(array_keys($options))->get(['id', 'file_path'])
            ->filter(fn (MediaAsset $asset) => MediaOptimizer::isBlogCover($disk->path($asset->file_path)))
            ->mapWithKeys(fn (MediaAsset $asset) => [$asset->id => $options[$asset->id]])
            ->all();
    }

    public static function table(Table $table): Table
    {
        $type = static::contentType();
        $columns = [
            ImageColumn::make('cover')->label('Kapak')->imageWidth(66)->imageHeight(41)
                ->state(fn (Content $record) => once(fn () => new Site)->cover($record))
                ->visible(in_array($type, ['service', 'product', 'post', 'slide'], true)),
            TextColumn::make('title')->label('Başlık')->searchable()->sortable()->weight('semibold'),
            TextColumn::make('locale')->label('Dil')->formatStateUsing(fn ($state) => SiteLanguages::options()[$state] ?? $state),
            TextColumn::make('status')->label('Durum')->badge()
                ->color(fn ($state) => $state === 'published' ? 'success' : 'gray')
                ->formatStateUsing(fn ($state) => $state === 'published' ? 'Yayında' : 'Taslak'),
            TextColumn::make('sort_order')->label('Sıra')->sortable(),
        ];
        if ($type === 'section') {
            $table->contentGrid(['default' => 1, 'sm' => 2, 'xl' => 3])->columns([
                Stack::make([
                    IconColumn::make('slug')->color('primary')->icon(fn (string $state) => 'heroicon-o-'.match ($state) {
                        'hero' => 'photo',
                        'benefits' => 'shield-check',
                        'services' => 'wrench-screwdriver',
                        'about' => 'building-office',
                        'products' => 'cube',
                        'applications' => 'squares-plus',
                        'blog' => 'newspaper',
                        'cta' => 'megaphone',
                        'reviews' => 'chat-bubble-left-right',
                        'quote' => 'document-currency-dollar',
                        'location' => 'map-pin',
                        default => 'rectangle-stack',
                    }),
                    TextColumn::make('sort_order')->state(fn (Content $record) => 'Bölüm '.($record->sort_order + 1))->badge()->color('gray'),
                    $columns[1], $columns[3],
                    TextColumn::make('excerpt')->limit(100)->wrap()->color('gray'),
                ])->space(2),
            ]);
        } else {
            $table->columns($columns);
        }

        return $table->defaultSort('sort_order')->reorderable('sort_order', static::usesFixedStructure())
            ->filters([
                SelectFilter::make('locale')->label('Dil')->options(fn () => SiteLanguages::options())
                    ->default(static::usesFixedStructure() ? 'tr' : null),
                SelectFilter::make('status')->label('Durum')->options(['draft' => 'Taslak', 'published' => 'Yayında']),
            ])->recordActions([
                Action::make('preview')->label('Ön izle')->url(fn (Content $record) => route('content.preview', $record))
                    ->openUrlInNewTab()->visible(fn (Content $record) => array_key_exists($record->type, config('kristal.collections')) || str_ends_with($record->type, '-category') || in_array($record->type, ['section', 'slide', 'benefit'], true)),
                EditAction::make()->modalWidth(Width::FourExtraLarge)
                    ->databaseTransaction()->mutateDataUsing(fn (array $data, Content $record) => static::keepHiddenMeta($data, $record)),
                DeleteAction::make(),
            ]);
    }

    private static function keepHiddenMeta(array $data, Content $record): array
    {
        $data['meta'] = SeoFields::mergeMeta($record->meta ?? [], $data['meta'] ?? []);

        return $data;
    }

}
