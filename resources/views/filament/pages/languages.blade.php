<x-filament-panels::page>
    <form wire:submit="save" class="kristal-admin-stack">
        {{ $this->form }}
        @if($canManageLanguages)<x-filament::button type="submit">Kaydet</x-filament::button>@endif
    </form>
    <x-filament::section heading="Seçilen dildeki içerikler">
        <ul class="kristal-admin-list">
            @foreach($modules as $module)
                <li><x-filament::link :href="$module['url']">{{ $module['label'] }} ({{ $module['count'] }})</x-filament::link></li>
            @endforeach
        </ul>
    </x-filament::section>
</x-filament-panels::page>
