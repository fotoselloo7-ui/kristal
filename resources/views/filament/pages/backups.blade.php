<x-filament-panels::page>
    <p>Yedekler özel depoda tutulur ve yalnızca yetkili yöneticiler tarafından indirilebilir.</p>
    @forelse($files as $file)
        <p><x-filament::link :href="route('backups.download', ['file' => $file])">{{ $file }}</x-filament::link></p>
    @empty
        <p>Henüz yedek oluşturulmadı.</p>
    @endforelse
    <x-filament::section heading="NetVera Lisans Durumu">
        <p>{{ $licenseStatus }}</p>
    </x-filament::section>
</x-filament-panels::page>
