<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\CustomerReviews;
use App\Support\GoogleReviews;
use App\Support\MapSettings;
use App\Support\MediaOptimizer;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class ReviewSettings extends Page
{
    protected static ?string $slug = 'musteri-yorumlari';
    protected static ?string $title = 'Müşteri Yorumları';
    protected string $view = 'filament.pages.reviews';
    public array $data = [];
    /** Fetched on request and shown only on this screen; never written to the database. */
    public ?array $preview = null;

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $map = MapSettings::current();
        $this->form->fill(GoogleReviews::settings() + ['place_id' => $map['place_id'], 'business_url' => $map['business_url'], 'items' => CustomerReviews::all()]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Ana sayfa')->columns(2)->schema([
                Toggle::make('show_home')->label('Yorum bölümünü göster')->columnSpanFull(),
                Select::make('source')->label('Yorum kaynağı')->options(GoogleReviews::SOURCES)->required()->selectablePlaceholder(false),
                TextInput::make('manual_count')->label('Kendi yorumlarınızdan gösterilecek sayı')->integer()->minValue(1)->maxValue(12)->required(),
            ]),
            Section::make('Kendi eklediğiniz müşteri yorumları')
                ->description('Yalnızca gerçek müşterilerinizden aldığınız ve yayınlamasına izin verdikleri görüşleri girin. Bu yorumlar sitede Google yorumu olarak gösterilmez.')
                ->schema([
                    Repeater::make('items')->hiddenLabel()->defaultItems(0)->maxItems(CustomerReviews::LIMIT)->addActionLabel('Yorum ekle')
                        ->collapsible()->itemLabel(fn (array $state): ?string => $state['author'] ?? null)->columns(2)->schema([
                            TextInput::make('author')->label('Müşteri adı')->required()->maxLength(80),
                            TextInput::make('role')->label('Firma veya görev (isteğe bağlı)')->maxLength(120),
                            Select::make('rating')->label('Müşterinin verdiği puan (isteğe bağlı)')
                                ->options([5 => '5 yıldız', 4 => '4 yıldız', 3 => '3 yıldız', 2 => '2 yıldız', 1 => '1 yıldız']),
                            Textarea::make('text')->label('Yorum metni')->required()->maxLength(600)->rows(3)->columnSpanFull(),
                            FileUpload::make('photo')->label('Profil fotoğrafı (isteğe bağlı, müşterinin izniyle)')
                                ->image()->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])->maxSize(5120)
                                ->disk('public')->directory('cms/reviews')->visibility('public')->saveUploadedFileUsing(MediaOptimizer::storeAvatar(...))
                                ->preventFilePathTampering(allowFilePathUsing: fn (string $file): bool => in_array($file, CustomerReviews::photos(), true))
                                ->imagePreviewHeight('110')->columnSpanFull(),
                            Toggle::make('published')->label('Sitede yayınla')->live(),
                            Checkbox::make('confirmed')->label('Gerçek müşteri yorumu, yayın izni alındı')
                                ->accepted(fn (Get $get): bool => (bool) $get('published'))
                                ->validationMessages(['accepted' => 'Yayınlamak için bu onayı işaretleyin.']),
                        ]),
                ]),
            Section::make('Google bağlantısı')->columns(2)
                ->description('API anahtarı panele girilmez; sunucudaki .env dosyasında GOOGLE_PLACES_API_KEY olarak saklanır. Google Cloud faturalandırması gerekir ve yorum alanı "Place Details Enterprise + Atmosphere" ücretlendirmesine girer.')
                ->schema([
                    Toggle::make('enabled')->label('Google yorum entegrasyonu etkin')->columnSpanFull(),
                    TextInput::make('place_id')->label('Place ID')->maxLength(255)->regex(MapSettings::PLACE_ID_PATTERN),
                    TextInput::make('business_url')->label('Google Haritalar bağlantısı')->required()->maxLength(500)->regex(MapSettings::LINK_PATTERN),
                    TextInput::make('daily_limit')->label('Günlük API isteği sınırı')->integer()->minValue(1)->maxValue(5000)->required()
                        ->helperText('Sınır dolunca bölüm yalnız Google Haritalar bağlantısını gösterir.'),
                ]),
            Section::make('Google yorum görünümü')->columns(2)->schema([
                TextInput::make('count')->label('Gösterilecek kart sayısı')->integer()->minValue(1)->maxValue(5)->required()
                    ->helperText('Google Places API en fazla 5 yorum döndürür.'),
                CheckboxList::make('ratings')->label('Gösterilecek yıldız grupları')->columns(5)->required()
                    ->options([1 => '1 yıldız', 2 => '2 yıldız', 3 => '3 yıldız', 4 => '4 yıldız', 5 => '5 yıldız'])
                    ->helperText('Filtre uygulanırsa sitede seçilmiş değerlendirmeler olduğu açıkça belirtilir. Genel puan Google\'dan geldiği gibi kalır.'),
                Select::make('sort')->label('Sıralama')->options(GoogleReviews::SORTS)->required(),
            ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = $this->form->getState();
        SiteSetting::updateOrCreate(['key' => GoogleReviews::KEY], ['value' => Arr::only($values, array_keys(GoogleReviews::defaults()))]);
        $previousPhotos = CustomerReviews::photos();
        SiteSetting::updateOrCreate(['key' => CustomerReviews::KEY], ['value' => ['items' => array_values($values['items'] ?? [])]]);
        // A removed customer photo is deleted from the public disk as well.
        Storage::disk('public')->delete(array_values(array_diff($previousPhotos, CustomerReviews::photos())));
        SiteSetting::updateOrCreate(['key' => MapSettings::KEY], ['value' => array_replace(
            Arr::except(MapSettings::current(), ['directions_url']),
            ['place_id' => $values['place_id'] ?? null, 'business_url' => $values['business_url']],
        )]);
        $this->preview = null;
        Notification::make()->title('Yorum ayarları kaydedildi.')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previewReviews')->label('Bağlantıyı sına ve ön izle')->icon('heroicon-o-arrow-path')
                ->action(function (): void {
                    abort_unless(static::canAccess(), 403);
                    if (! GoogleReviews::ready()) {
                        Notification::make()->title('Entegrasyonu etkinleştirin, Place ID girin ve sunucuya API anahtarını ekleyin.')->warning()->send();

                        return;
                    }
                    if (! RateLimiter::attempt('kristal-review-preview:'.auth()->id(), 3, fn () => $this->preview = GoogleReviews::fetch(), 60)) {
                        Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send();
                    } elseif ($this->preview === null) {
                        Notification::make()->title('Google yanıtı alınamadı. Aşağıdaki hata bilgisini kontrol edin.')->danger()->send();
                    }
                }),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'status' => GoogleReviews::status(),
            'settings' => GoogleReviews::settings(),
            'keyPresent' => filled(config('kristal.google_places_key')),
            'placePresent' => MapSettings::current()['place_id'] !== null,
        ];
    }
}
