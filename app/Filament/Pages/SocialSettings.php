<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\SocialLinks;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class SocialSettings extends Page
{
    protected static ?string $slug = 'sosyal-medya';
    protected static ?string $title = 'Sosyal Medya Hesapları';
    protected string $view = 'filament.pages.settings-form';
    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->is_admin === true;
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->form->fill(SocialLinks::values());
    }

    public function form(Schema $schema): Schema
    {
        $fields = [];
        foreach (SocialLinks::NETWORKS as $network => [$label]) {
            $fields[] = TextInput::make($network)->label($label.' adresi')->maxLength(300)
                ->regex(SocialLinks::pattern($network))
                ->validationMessages(['regex' => 'https:// ile başlayan '.$label.' sayfa adresini girin.']);
        }

        return $schema->statePath('data')->components([
            Section::make('Hesaplar')->columns(2)
                ->description('Yalnız doldurduğunuz hesapların ikonu footerda ve telefonda üst menünün yanında görünür. Boş bırakılan hesap gizlenir.')
                ->schema($fields),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);
        $values = Arr::only($this->form->getState(), array_keys(SocialLinks::NETWORKS));
        SiteSetting::updateOrCreate(['key' => SocialLinks::KEY], ['value' => $values]);
        Notification::make()->title('Sosyal medya hesapları kaydedildi.')->success()->send();
    }
}
