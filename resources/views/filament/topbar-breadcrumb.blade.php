@php($activeItem = collect(filament()->getNavigation())->flatMap(fn ($group) => $group->getItems())->first(fn ($item) => $item->isActive()))
<div class="kristal-top-crumb" aria-label="Yönetim konumu">
    @if($activeItem && $activeItem->getLabel() !== 'Yönetim Merkezi')
        <a href="{{ \App\Filament\Pages\ManagementDashboard::getUrl() }}" aria-label="Yönetim Merkezi"><x-filament::icon icon="heroicon-o-home" /></a>
        <x-filament::icon icon="heroicon-o-chevron-right" />
        <span aria-current="page">{{ $activeItem->getLabel() }}</span>
    @endif
</div>
