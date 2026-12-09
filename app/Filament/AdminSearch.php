<?php

namespace App\Filament;

use Filament\Facades\Filament;
use Filament\GlobalSearch\GlobalSearchResult;
use Filament\GlobalSearch\GlobalSearchResults;
use Filament\GlobalSearch\Providers\DefaultGlobalSearchProvider;
use Illuminate\Support\Str;

final class AdminSearch extends DefaultGlobalSearchProvider
{
    public function getResults(string $query): ?GlobalSearchResults
    {
        $query = trim(Str::limit($query, 125, ''));
        if (Str::length($query) < 2) {
            return GlobalSearchResults::make();
        }

        $modules = collect(Filament::getNavigation())
            ->flatMap(fn ($group) => $group->getItems())
            ->filter(fn ($item) => Str::contains(Str::ascii($item->getLabel()), Str::ascii($query), ignoreCase: true))
            ->take(8)
            ->map(fn ($item) => new GlobalSearchResult($item->getLabel(), $item->getUrl()));

        return parent::getResults($query)->category('Yönetim ekranları', $modules);
    }
}
