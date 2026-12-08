<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\BrandAppearance;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BrandSettings extends Page
{
    protected static ?string $slug = 'marka-ve-gorunum';
    protected static ?string $title = 'Marka ve Görünüm Ayarları';
    protected string $view = 'filament.pages.brand-settings';

    public array $data = [];
    private ?SiteSetting $settingRecord = null;

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->form->fill(['value' => $this->setting()->value]);
    }

    public function form(Schema $schema): Schema
    {
        $images = [];
        foreach (BrandAppearance::IMAGE_LABELS as $key => $label) {
            $limit = $key === 'favicon' ? 1024 : 4096;
            $images[] = FileUpload::make('value.'.$key)
                ->label($label)
                ->image()
                ->acceptedFileTypes(['image/png', 'image/webp', 'image/jpeg'])
                ->rules(["dimensions:max_width={$limit},max_height={$limit}"])
                ->maxSize($key === 'favicon' ? 512 : 3072)
                ->disk('public')
                ->directory(BrandAppearance::directory($key))
                ->visibility('public')
                ->imagePreviewHeight('110')
                ->preventFilePathTampering();
        }

        $colors = [];
        foreach (BrandAppearance::COLOR_LABELS as $key => $label) {
            $colors[] = ColorPicker::make('value.'.$key)->label($label)->hex()->regex(BrandAppearance::COLOR_PATTERN);
        }

        $sections = [
            Section::make('Logolar ve favicon')->description('PNG, WebP veya JPEG yükleyin. Yükleme alanı seçili görselin ön izlemesini gösterir. Boş alanlarda varsayılan marka kullanılır.')
                ->columns(2)->schema($images),
            Section::make('Renkler')->description('Boş bırakılan renklerde onaylı tasarımın renkleri kullanılır.')
                ->columns(3)->schema($colors),
        ];
        foreach (['header_logo', 'footer_logo', 'admin_logo'] as $logo) {
            $dimensions = [];
            foreach (BrandAppearance::LOGO_SIZES as $key => [$label, $min, $max]) {
                $dimensions[] = TextInput::make("value.{$logo}_{$key}")->label($label)
                    ->integer()->minValue($min)->maxValue($max)->suffix('px');
            }
            $sections[] = Section::make(BrandAppearance::IMAGE_LABELS[$logo].' ölçüleri')
                ->description('Ölçüler üst sınırdır. Logo kendi oranını korur ve ekrana sığacak şekilde küçülür.')
                ->columns(4)->schema($dimensions);
        }

        return $schema->model(fn (): SiteSetting => $this->setting())->statePath('data')->components($sections);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $data = $this->form->getState();
        $this->store(array_filter($data['value'] ?? [], fn ($value): bool => filled($value)));
        Notification::make()->title('Marka ayarları kaydedildi.')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Siteyi Ön İzle')->url(route('home'))->openUrlInNewTab(),
            Action::make('resetBrand')->label('Varsayılan Ayarlara Dön')->color('gray')->requiresConfirmation()
                ->modalDescription('Yüklenen marka görselleri ve özel renk ve ölçü seçimleri kaldırılacak.')
                ->modalSubmitActionLabel('Varsayılanları uygula')
                ->action(function (): void {
                    abort_unless(static::canAccess(), 403);
                    $this->store([]);
                    $this->form->fill(['value' => []]);
                    Notification::make()->title('Varsayılan marka ayarları uygulandı.')->success()->send();
                }),
        ];
    }

    private function setting(): SiteSetting
    {
        abort_unless(static::canAccess(), 403);

        return $this->settingRecord ??= SiteSetting::firstOrCreate(['key' => BrandAppearance::SETTING_KEY], ['value' => []]);
    }

    private function store(array $values): void
    {
        $record = $this->setting();
        $previous = DB::transaction(function () use ($record, $values): array {
            $locked = SiteSetting::whereKey($record->id)->lockForUpdate()->firstOrFail();
            $old = $locked->value ?? [];
            if ($old !== ($record->value ?? [])) {
                throw ValidationException::withMessages(['data.value' => 'Ayarlar başka bir oturumda değişti. Sayfayı yenileyip yeniden deneyin.']);
            }

            $locked->update(['value' => $values]);

            return $old;
        });
        $record->refresh();

        foreach (array_keys(BrandAppearance::IMAGE_LABELS) as $key) {
            $file = $previous[$key] ?? null;
            if ($file !== ($values[$key] ?? null) && BrandAppearance::isManagedImage($key, $file)) {
                Storage::disk('public')->delete($file);
            }
        }
    }
}
