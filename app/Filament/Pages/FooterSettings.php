<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\FooterCredit;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class FooterSettings extends Page
{
    protected static ?string $slug = 'footer';
    protected static ?string $title = 'Footer (Alt Bölüm)';
    protected string $view = 'filament.pages.settings-form';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->form->fill(FooterCredit::values());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('En alttaki imza satırı')
                ->description('Her sayfanın en altında görünür. Metni boş bırakırsanız satır gizlenir.')
                ->schema([
                    TextInput::make('credit_text')->label('İmza metni')->maxLength(160),
                    TextInput::make('credit_url')->label('Bağlantı adresi')->maxLength(300)
                        ->regex(FooterCredit::URL_PATTERN)
                        ->validationMessages(['regex' => 'Adres https:// ile başlamalıdır.']),
                ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = Arr::only($this->form->getState(), array_keys(FooterCredit::defaults()));
        SiteSetting::updateOrCreate(['key' => FooterCredit::KEY], ['value' => $values]);
        Notification::make()->title('Footer ayarları kaydedildi.')->success()->send();
    }
}
