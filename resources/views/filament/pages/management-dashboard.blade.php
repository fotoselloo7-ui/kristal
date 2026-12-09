<x-filament-panels::page>
    @if($shortcuts->isNotEmpty())
        <x-filament::section heading="Siteyi yönet">
            <nav class="kristal-admin-shortcuts" aria-label="Yönetim kısayolları">
                @foreach($shortcuts as $shortcut)
                    <a class="kristal-admin-shortcut" href="{{ $shortcut['url'] }}">
                        <x-filament::icon :icon="$shortcut['icon']" />
                        <span>{{ $shortcut['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </x-filament::section>
    @endif
    <x-filament::section heading="İçerik ve talepler">
        <dl class="kristal-admin-summary">
            @foreach($counts as $label => $count)
                <div><dt>{{ $label }}</dt><dd class="kristal-admin-stat">{{ $count }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
    <x-filament::section heading="Yayıma hazır çevirisi eksik içerikler">
        <dl class="kristal-admin-summary">
            @foreach($missing as $language => $count)
                <div><dt>{{ $language }}</dt><dd class="kristal-admin-stat">{{ $count }}</dd></div>
            @endforeach
        </dl>
    </x-filament::section>
    @if($admin)
        <x-filament::section heading="Sistem">
            <dl class="kristal-admin-summary">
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
                <dl class="kristal-admin-summary">
                    @foreach($metricLabels as $event => $label)
                        <div><dt>{{ $label }}</dt><dd class="kristal-admin-stat">{{ $metrics[$event] ?? 0 }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </x-filament::section>
        <x-filament::section heading="Son yönetim işlemleri">
            <ul class="kristal-admin-list">
                @forelse($recent as $activity)
                    <li>{{ $activity->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}
                        · {{ $activity->actor ?? 'Silinmiş hesap' }}
                        · {{ $activity->subjectLabel() }} #{{ $activity->subject_id }}
                        · {{ $activity->eventLabel() }}</li>
                @empty
                    <li>Henüz yönetim işlemi kaydı yok.</li>
                @endforelse
            </ul>
        </x-filament::section>
    @endif
</x-filament-panels::page>
