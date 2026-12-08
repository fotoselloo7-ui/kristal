<x-filament-panels::page>
    <x-filament::section heading="İçerik ve talepler">
        <dl class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($counts as $label => $count)
                <div><dt>{{ $label }}</dt><dd class="text-xl font-semibold">{{ $count }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
    <x-filament::section heading="Yayıma hazır çevirisi eksik içerikler">
        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach($missing as $language => $count)
                <div><dt>{{ $language }}</dt><dd class="text-xl font-semibold">{{ $count }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
    @if($admin)
        <x-filament::section heading="Sistem">
            <dl class="grid gap-4 sm:grid-cols-3">
                <div><dt>Lisans</dt><dd>{{ $license }}</dd></div>
                <div><dt>Son yedek</dt><dd>{{ $lastBackup }}</dd></div>
                <div><dt>Yerel sağlık kontrolleri</dt><dd>{{ $healthy ? 'Başarılı' : 'İnceleme gerekli' }}</dd></div>
            </dl>
        </x-filament::section>
        <x-filament::section heading="İzinli ölçümler · Son 30 gün">
            @if(! $metricsEnabled)<p>İlk taraf ölçümü kapalıdır.</p>@endif
            @if($metrics === [])
                <p>Bu dönem için ölçüm verisi yok.</p>
            @else
                <dl class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($metricLabels as $event => $label)
                        <div><dt>{{ $label }}</dt><dd class="text-xl font-semibold">{{ $metrics[$event] ?? 0 }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </x-filament::section>
        <x-filament::section heading="Son yönetim işlemleri">
            <ul class="space-y-2">
                @forelse($recent as $activity)
                    <li>{{ $activity->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}
                        · {{ $activity->actor ?? 'Silinmiş hesap' }}
                        · {{ ['created' => 'oluşturdu', 'updated' => 'güncelledi', 'deleted' => 'sildi'][$activity->event] ?? $activity->event }}
                        {{ $activity->subject_type }} #{{ $activity->subject_id }}</li>
                @empty
                    <li>Henüz yönetim işlemi kaydı yok.</li>
                @endforelse
            </ul>
        </x-filament::section>
    @endif
</x-filament-panels::page>
