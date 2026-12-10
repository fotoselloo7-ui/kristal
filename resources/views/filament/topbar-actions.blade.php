@php
    $canSeeInbox = \App\Filament\Resources\QuoteInquiryResource::canAccess();
    $pending = $canSeeInbox
        ? \App\Models\Inquiry::where('status', 'new')->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind')
        : collect();
@endphp
<div class="kristal-topbar-actions">
    <a class="kristal-site-link" href="{{ url('/') }}" target="_blank" rel="noopener" aria-label="Siteyi Görüntüle">
        <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" />
        <span>Siteyi Görüntüle</span>
    </a>
    <x-filament::dropdown placement="bottom-end" teleport>
        <x-slot name="trigger">
            <button class="kristal-header-icon" type="button" aria-label="Bildirimler">
                <x-filament::icon icon="heroicon-o-bell" />
                @if($pending->sum()) <span class="kristal-notification-dot"></span> @endif
            </button>
        </x-slot>
        <x-filament::dropdown.header>Bildirimler</x-filament::dropdown.header>
        @if($canSeeInbox)
            <x-filament::dropdown.list>
                <x-filament::dropdown.list.item tag="a" :href="\App\Filament\Resources\QuoteInquiryResource::getUrl()"
                    icon="heroicon-o-document-currency-dollar">Yeni teklifler · {{ $pending['quote'] ?? 0 }}</x-filament::dropdown.list.item>
                <x-filament::dropdown.list.item tag="a" :href="\App\Filament\Resources\MessageInquiryResource::getUrl()"
                    icon="heroicon-o-envelope">Yeni mesajlar · {{ $pending['message'] ?? 0 }}</x-filament::dropdown.list.item>
                <x-filament::dropdown.list.item tag="a" :href="\App\Filament\Resources\SupportInquiryResource::getUrl()"
                    icon="heroicon-o-lifebuoy">Yeni destek talepleri · {{ $pending['support'] ?? 0 }}</x-filament::dropdown.list.item>
            </x-filament::dropdown.list>
        @else
            <x-filament::dropdown.header>Yeni bildirim yok</x-filament::dropdown.header>
        @endif
    </x-filament::dropdown>
    <x-filament::dropdown placement="bottom-end" teleport>
        <x-slot name="trigger">
            <button class="kristal-header-icon" type="button" aria-label="Tema değiştir">
                <x-filament::icon icon="heroicon-o-sun" />
            </button>
        </x-slot>
        <x-filament::dropdown.header>Görünüm</x-filament::dropdown.header>
        <div class="kristal-theme-switcher"><x-filament-panels::theme-switcher /></div>
    </x-filament::dropdown>
</div>
