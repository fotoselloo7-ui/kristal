<x-filament-panels::page>
    <p>Yedekler özel depoda tutulur ve yalnızca yetkili yöneticiler tarafından indirilebilir.</p>
    @forelse($files as $file)
        <p><x-filament::link :href="route('backups.download', ['file' => $file])">{{ $file }}</x-filament::link></p>
    @empty
        <p>Henüz SQL yedeği oluşturulmadı.</p>
    @endforelse
</x-filament-panels::page>
