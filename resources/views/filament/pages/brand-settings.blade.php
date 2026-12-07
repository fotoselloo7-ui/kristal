<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        @error('data.value')
            <p role="alert">{{ $message }}</p>
        @enderror
        {{ $this->form }}
        <x-filament::button type="submit">Kaydet</x-filament::button>
    </form>
</x-filament-panels::page>
