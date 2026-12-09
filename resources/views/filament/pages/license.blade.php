<x-filament-panels::page>
    <x-filament::section heading="NetVera">
        <dl class="kristal-admin-summary">
            <div><dt class="font-semibold">Durum</dt><dd>{{ $status }}</dd></div>
            <div><dt class="font-semibold">Ürün</dt><dd>{{ $license['product'] ?? 'Doğrulanmış kod bekleniyor' }}</dd></div>
            <div><dt class="font-semibold">Alan adı</dt><dd>{{ $license['domain'] ?? 'APP_URL ayarlanmalı' }}</dd></div>
            <div><dt class="font-semibold">Kurulum kimliği</dt><dd>{{ $license['id'] ?? 'İlk etkinleştirmede oluşturulur' }}</dd></div>
            <div><dt class="font-semibold">Lisans türü</dt><dd>{{ match($license['kind'] ?? null) {'lifetime' => 'Ömür boyu', 'term' => 'Süreli', default => '—'} }}</dd></div>
            @foreach(['last' => 'Son kontrol', 'next' => 'Sonraki kontrol', 'expires' => 'Bitiş tarihi'] as $key => $label)
                <div><dt class="font-semibold">{{ $label }}</dt><dd>{{ isset($license[$key]) ? \Carbon\CarbonImmutable::createFromTimestamp($license[$key], 'Europe/Istanbul')->format('d.m.Y H:i') : '—' }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
</x-filament-panels::page>
