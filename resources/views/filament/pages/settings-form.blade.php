<x-filament-panels::page>
    <form wire:submit="save" class="kristal-admin-stack">
        {{ $this->form }}
        <x-filament::button type="submit">Kaydet</x-filament::button>
    </form>
</x-filament-panels::page>
