<x-filament-panels::page class="kristal-dashboard-page">
    <div class="kristal-dashboard">
        <section class="kristal-kpis" aria-label="Yayın ve talep özeti">
            @foreach($kpis as $kpi)
                <a class="kristal-kpi kristal-card" href="{{ $kpi['url'] }}">
                    <span class="kristal-kpi-icon" data-tone="{{ $kpi['tone'] }}">
                        <x-filament::icon :icon="'heroicon-o-'.$kpi['icon']" />
                    </span>
                    <span class="kristal-kpi-label">{{ $kpi['label'] }}</span>
                    <strong>{{ number_format($kpi['value'], 0, ',', '.') }}</strong>
                </a>
            @endforeach
        </section>

        <div class="kristal-dashboard-row">
            <section class="kristal-card kristal-dashboard-panel" aria-labelledby="ziyaret-analizi">
                <div class="kristal-card-heading">
                    <h2 id="ziyaret-analizi">Ziyaret ve Etkileşim Analizi</h2>
                    <span>Son 30 gün</span>
                </div>
                @if($admin && $metricsEnabled && $metrics !== [])
                    @php($maximum = max(1, ...array_values($metrics)))
                    <div class="kristal-metric-list">
                        @foreach($metricLabels as $event => $label)
                            <div class="kristal-progress">
                                <div><span>{{ $label }}</span><span>{{ $metrics[$event] ?? 0 }}</span></div>
                                <progress value="{{ $metrics[$event] ?? 0 }}" max="{{ $maximum }}" aria-label="{{ $label }}"></progress>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kristal-chart-empty">
                        <x-filament::icon icon="heroicon-o-chart-bar" />
                        <p>{{ $admin ? 'Henüz ölçüm verisi bulunmuyor' : 'Ziyaret analizi yönetici erişimi gerektirir' }}</p>
                        @if($admin)
                            <span>{{ $metricsEnabled ? 'İzinli ziyaretler kaydedildiğinde burada görüntülenir.' : 'İzinli ölçüm etkinleştirildiğinde görüntülenir.' }}</span>
                        @endif
                    </div>
                @endif
            </section>
            <section class="kristal-card kristal-dashboard-panel" aria-labelledby="icerik-sagligi">
                <div class="kristal-card-heading"><h2 id="icerik-sagligi">İçerik Sağlığı</h2></div>
                <div class="kristal-health-list">
                    @foreach($health as $row)
                        <div class="kristal-progress">
                            <div>
                                @if($row['url']) <a href="{{ $row['url'] }}">{{ $row['label'] }}</a>
                                @else <span>{{ $row['label'] }}</span> @endif
                                <span>{{ $row['value'] }} / {{ $row['total'] }}</span>
                            </div>
                            <progress value="{{ $row['value'] }}" max="{{ max(1, $row['total']) }}" aria-label="{{ $row['label'] }}"></progress>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="kristal-dashboard-row">
            <section class="kristal-card kristal-dashboard-panel" aria-labelledby="hizli-islemler">
                <div class="kristal-card-heading"><h2 id="hizli-islemler">Hızlı İşlemler</h2></div>
                <nav class="kristal-admin-shortcuts" aria-label="Yönetim kısayolları">
                    @foreach($shortcuts as $shortcut)
                        <a class="kristal-admin-shortcut" href="{{ $shortcut['url'] }}">
                            <x-filament::icon :icon="'heroicon-o-'.$shortcut['icon']" />
                            <span>{{ $shortcut['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </section>
            @if($admin)
                <section class="kristal-card kristal-dashboard-panel" id="sistem-durumu" aria-labelledby="sistem-durumu-baslik">
                    <div class="kristal-card-heading"><h2 id="sistem-durumu-baslik">Sistem Durumu</h2></div>
                    <dl class="kristal-system-list">
                        <div><dt><i data-tone="{{ $healthy ? 'green' : 'red' }}"></i>Sistem sağlığı</dt>
                            <dd data-tone="{{ $healthy ? 'green' : 'red' }}">{{ $healthy ? 'Başarılı' : 'İnceleme gerekli' }}</dd></div>
                        <div><dt><i data-tone="{{ $licenseTone }}"></i>Lisans</dt>
                            <dd data-tone="{{ $licenseTone }}"><a href="{{ \App\Filament\Pages\LicenseManagement::getUrl() }}">{{ $license }}</a></dd></div>
                        <div><dt><i data-tone="blue"></i>Yedekleme</dt>
                            <dd><a href="{{ \App\Filament\Pages\Backups::getUrl() }}">{{ $lastBackup }}</a></dd></div>
                        <div><dt><i data-tone="{{ $smtpConfigured ? 'green' : 'amber' }}"></i>SMTP</dt>
                            <dd><a href="{{ \App\Filament\Pages\SystemMail::getUrl() }}">{{ $smtpConfigured ? 'Etkin' : 'Kontrol et' }}</a></dd></div>
                    </dl>
                </section>
            @endif
        </div>

        @if($admin)
            <div class="kristal-dashboard-row">
                <section class="kristal-card kristal-dashboard-panel">
                    <div class="kristal-card-heading"><h2>Son Teklif Talepleri</h2></div>
                    <ul class="kristal-recent-list">
                        @forelse($recentQuotes as $quote)
                            <li><a href="{{ \App\Filament\Resources\QuoteInquiryResource::getUrl(parameters: ['tableAction' => 'edit', 'tableActionRecord' => $quote->id]) }}">
                                {{ $quote->reference ?? 'KG-'.$quote->id }}</a>
                                <span>{{ $quote->statuses()[$quote->status] ?? $quote->status }}</span></li>
                        @empty
                            <li>Henüz teklif talebi bulunmuyor.</li>
                        @endforelse
                    </ul>
                </section>
                <section class="kristal-card kristal-dashboard-panel">
                    <div class="kristal-card-heading"><h2>Son Yönetim İşlemleri</h2></div>
                    <ul class="kristal-recent-list">
                        @forelse($recent as $activity)
                            <li>{{ $activity->subjectLabel() }} #{{ $activity->subject_id }} · {{ $activity->eventLabel() }}
                                <span>{{ $activity->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</span></li>
                        @empty
                            <li>Henüz yönetim işlemi kaydı bulunmuyor.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
