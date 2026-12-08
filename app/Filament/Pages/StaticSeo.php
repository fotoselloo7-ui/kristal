<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Support\SeoFields;
use App\Models\SiteSetting;
use App\Support\SiteSeo;
use App\Support\SiteLanguages;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;

class StaticSeo extends Page
{
    protected static ?string $slug = 'seo-sabit-sayfalar';
    protected static ?string $title = 'Sabit Sayfa SEO Ayarları';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected static ?string $navigationParentItem = 'SEO Yönetim Merkezi';
    protected string $view = 'filament.pages.settings-form';

    #[Locked]
    public ?string $pagePath = null;
    #[Locked]
    public string $locale = 'tr';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->loadPath('/');
    }

    public function form(Schema $schema): Schema
    {
        $saved = SiteSeo::staticValues($this->locale);
        $pages = collect(SiteSeo::paths())->map(function (string $title, string $path) use ($saved): string {
            $meta = $saved[$path] ?? [];

            return blank($meta['seo_title'] ?? null) || blank($meta['seo_description'] ?? null)
                ? $title.' · SEO bilgisi eksik' : $title;
        })->all();

        return $schema->statePath('data')->components([
            Select::make('locale')->label('Dil')->options(fn () => SiteLanguages::options())->required()->live()
                ->afterStateUpdated(function (?string $state): void {
                    if (isset(SiteLanguages::options()[$state])) {
                        $this->locale = $state;
                        $this->loadPath($this->pagePath ?? '/');
                    }
                }),
            Select::make('path')->label('Sayfa')->options($pages)->required()
                ->live()->afterStateUpdated(fn (?string $state) => $this->loadPath($state)),
            Section::make('Arama ve paylaşım')->columns(2)->schema(SeoFields::make(
                'meta',
                fn (string $file): bool => $file === (SiteSeo::staticValues($this->locale)[$this->pagePath]['og_image'] ?? null),
            )),
        ]);
    }

    private function loadPath(?string $path): void
    {
        abort_unless(static::canAccess(), 403);
        if ($path === null || ! array_key_exists($path, SiteSeo::paths())) {
            return;
        }
        $this->pagePath = $path;
        $this->form->fill(['path' => $path, 'locale' => $this->locale, 'meta' => SiteSeo::staticValues($this->locale)[$path] ?? []]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $data = $this->form->getState();
        abort_unless($data['locale'] === $this->locale && $data['path'] === $this->pagePath && array_key_exists($data['path'], SiteSeo::paths()), 422);
        DB::transaction(function () use ($data): void {
            $row = SiteSetting::firstOrCreate(['key' => SiteSeo::settingKey($this->locale)], ['value' => []]);
            $row = SiteSetting::whereKey($row->id)->lockForUpdate()->firstOrFail();
            $value = $row->value ?? [];
            $value[$data['path']] = $data['meta'] ?? [];
            $row->update(['value' => $value]);
        });
        Notification::make()->title('SEO ayarları kaydedildi.')->success()->send();
    }
}
