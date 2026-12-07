<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ContentResource;
use App\Models\Content;
use Filament\Pages\Page;

class Languages extends Page
{
    protected static ?string $slug = 'diller';
    protected static ?string $title = 'Dil Yönetimi';
    protected static string | \UnitEnum | null $navigationGroup = 'Site';
    protected string $view = 'filament.pages.languages';

    public static function canAccess(): bool
    {
        return auth()->user()?->canManageContent() === true;
    }

    protected function getViewData(): array
    {
        $counts = Content::where('locale', 'en')->selectRaw('type, count(*) as total')
            ->groupBy('type')->pluck('total', 'type');
        $modules = [];
        foreach (filament()->getCurrentPanel()->getResources() as $resource) {
            if (is_subclass_of($resource, ContentResource::class) && ! $resource::usesFixedStructure() && $resource::canViewAny()) {
                $modules[] = [
                    'label' => $resource::getNavigationLabel(),
                    'count' => $counts[$resource::contentType()] ?? 0,
                    'url' => $resource::getUrl('index', ['tableFilters' => ['locale' => ['value' => 'en']]]),
                ];
            }
        }

        return ['modules' => $modules];
    }
}
