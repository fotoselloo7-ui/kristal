<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ContentResource;
use App\Models\Content;
use App\Models\SiteRedirect;
use App\Models\SiteSetting;
use App\Support\Site;
use App\Support\SiteLanguages;
use Filament\Actions\Action;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

class Languages extends Page
{
    protected static ?string $slug = 'diller';
    protected static ?string $title = 'Dil Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected string $view = 'filament.pages.languages';
    #[Locked]
    public string $code = 'tr';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->canManageContent() === true;
    }

    public function mount(): void
    {
        $this->loadLanguage('tr');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Select::make('language')->label('Dil')->options(fn () => SiteLanguages::options())->required()->live()
                ->afterStateUpdated(fn (?string $state) => $this->loadLanguage($state)),
            Section::make('Dil ayarları')->columns(2)->schema([
                TextInput::make('name')->label('Dil adı')->maxLength(45)->required(),
                TextInput::make('flag')->label('Bayrak ülke kodu')->maxLength(2)->regex('/^[A-Z]{2}$/D')->required(),
                TextInput::make('order')->label('Sıra')->integer()->minValue(0)->maxValue(1000)->required(),
                TextInput::make('description')->label('Site açıklaması')->maxLength(170)->visible(fn () => $this->code !== 'tr'),
                TextInput::make('address')->label('Çevrilmiş iletişim adresi')->maxLength(220)->visible(fn () => $this->code !== 'tr'),
                Toggle::make('enabled')->label('Dili yayımla')->disabled(fn () => $this->code === 'tr'),
                Toggle::make('forms')->label('Çevrilmiş teklif ve iletişim formlarını yayımla')->visible(fn () => $this->code !== 'tr'),
            ]),
            KeyValue::make('routes')->label('Çevrilmiş URL parçaları')->keyLabel('Mevcut yol')->valueLabel('Çevrilmiş URL parçası')
                ->addable(false)->deletable(false)->editableKeys(false)->visible(fn () => $this->code !== 'tr'),
            KeyValue::make('labels')->label('Formlar, sabit başlıklar ve sistem metinleri')->keyLabel('Metin kodu')->valueLabel('Çeviri')
                ->addable(false)->deletable(false)->editableKeys(false),
        ]);
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->is_admin, 403);
        $data = $this->form->getState();
        abort_unless($data['language'] === $this->code, 422);
        $labels = [];
        foreach (SiteLanguages::keys() as $key) {
            $value = $data['labels'][$key] ?? null;
            $limit = in_array($key, ['quote_cta', 'send_quote', 'send', 'deny', 'allow'], true) ? 32 : 350;
            if (filled($value) && (! is_string($value) || mb_strlen($value) > $limit)) {
                throw ValidationException::withMessages(['data.labels' => $key.' alanı '.$limit.' karakteri aşmamalıdır.']);
            }
            if (filled($value)) {
                $labels[$key] = trim($value);
            }
        }
        $routes = SiteLanguages::routeNames($this->code, $data['routes'] ?? []);
        foreach ($routes as $slug) {
            if (! is_string($slug) || strlen($slug) > 75 || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug)) {
                throw ValidationException::withMessages(['data.routes' => 'Yol parçalarında küçük harf, rakam ve kısa çizgi kullanın.']);
            }
        }
        if (count($routes) !== count(array_unique($routes))) {
            throw ValidationException::withMessages(['data.routes' => 'Her yol parçası farklı olmalıdır.']);
        }
        $settings = [
            'name' => $data['name'], 'flag' => $data['flag'], 'order' => (int) $data['order'],
            'enabled' => $this->code === 'tr' || ! empty($data['enabled']),
            'forms' => ! empty($data['forms']), 'labels' => $labels, 'routes' => $routes,
            'description' => $data['description'] ?? null, 'address' => $data['address'] ?? null,
        ];
        if ($settings['enabled'] && ! SiteLanguages::published($this->code, $settings)) {
            throw ValidationException::withMessages(['data.labels' => 'Yayınlamadan önce bütün sistem metinlerini çevirin.']);
        }
        $this->persist($this->code, $settings);
        Notification::make()->title('Dil ayarları kaydedildi.')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('addLanguage')->label('Dil ekle')->visible(fn () => auth()->user()?->is_admin === true)
                ->schema([
                    TextInput::make('code')->label('ISO 639-1 kodu')->regex('/^[a-z]{2}$/D')->maxLength(2)->required(),
                    TextInput::make('name')->label('Dil adı')->maxLength(45)->required(),
                    TextInput::make('flag')->label('Bayrak ülke kodu')->regex('/^[A-Z]{2}$/D')->maxLength(2)->required(),
                ])->action(function (array $data): void {
                    abort_unless(auth()->user()?->is_admin, 403);
                    $code = $data['code'];
                    if ($code === 'up' || ! in_array($code, explode(' ', config('kristal.iso_languages')), true)) {
                        throw ValidationException::withMessages(['data.code' => 'Geçerli bir ISO 639-1 kodu girin.']);
                    }
                    $this->persist($code, ['name' => $data['name'], 'flag' => $data['flag'], 'enabled' => false, 'order' => 100], creating: true);
                    $this->loadLanguage($code);
                }),
        ];
    }

    protected function getViewData(): array
    {
        $counts = Content::where('locale', $this->code)->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        $modules = [];
        foreach (filament()->getCurrentPanel()->getResources() as $resource) {
            if (is_subclass_of($resource, ContentResource::class) && $resource::canViewAny()) {
                $modules[] = [
                    'label' => $resource::getNavigationLabel(), 'count' => $counts[$resource::contentType()] ?? 0,
                    'url' => $resource::getUrl('index', ['tableFilters' => ['locale' => ['value' => $this->code]]]),
                ];
            }
        }

        return ['modules' => $modules, 'canManageLanguages' => auth()->user()?->is_admin === true];
    }

    private function loadLanguage(?string $code): void
    {
        $language = SiteLanguages::all()[$code] ?? null;
        if (! $language) {
            return;
        }
        $this->code = $code;
        $this->form->fill(array_replace($language, [
            'language' => $code, 'order' => $language['order'] ?? ((int) array_search($code, array_keys(SiteLanguages::defaults()), true) * 10),
            'routes' => SiteLanguages::routeNames($code, $language['routes'] ?? []),
            'labels' => SiteLanguages::dictionary($code, $language['labels'] ?? []) + array_fill_keys(SiteLanguages::keys(), ''),
        ]));
    }

    private function persist(string $code, array $language, bool $creating = false): void
    {
        DB::transaction(function () use ($code, $language, $creating): void {
            $first = SiteSetting::firstOrCreate(['key' => SiteLanguages::SETTING], ['value' => []]);
            $row = SiteSetting::whereKey($first->id)->lockForUpdate()->firstOrFail();
            $values = $row->value ?? [];
            if ($creating && isset(SiteLanguages::combine($values)[$code])) {
                throw ValidationException::withMessages(['data.code' => 'Bu dil zaten kayıtlı.']);
            }
            $previous = SiteLanguages::combine($values)[$code] ?? null;
            if ($code !== 'tr' && $previous && SiteLanguages::published($code, $previous) && SiteLanguages::published($code, $language)
                && SiteLanguages::routeNames($code, $previous['routes'] ?? []) !== $language['routes']) {
                $site = new Site(locale: $code, languages: SiteLanguages::combine($values));
                foreach ($site->publicPaths() as $path) {
                    $old = SiteLanguages::path($path, $code, $previous);
                    $new = SiteLanguages::path($path, $code, $language);
                    if ($old !== $new) {
                        SiteRedirect::where('source', $new)->delete();
                        SiteRedirect::where('destination', $old)->update(['destination' => $new]);
                        SiteRedirect::updateOrCreate(['source' => $old], ['destination' => $new]);
                    }
                }
            }
            $values[$code] = $language;
            $row->update(['value' => $values]);
        });
    }
}
