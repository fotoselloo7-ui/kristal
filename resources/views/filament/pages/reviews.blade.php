<x-filament-panels::page>
    <x-filament::section heading="Bağlantı durumu">
        @php($time = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->timezone('Europe/Istanbul')->format('d.m.Y H:i') : '—')
        <dl class="kristal-admin-summary">
            <div><dt class="font-semibold">Durum</dt><dd>{{ \App\Support\GoogleReviews::ready() ? 'Hazır' : 'Beklemede' }}</dd></div>
            <div><dt class="font-semibold">API anahtarı</dt><dd>{{ $keyPresent ? 'Sunucuda tanımlı' : 'Tanımlı değil' }}</dd></div>
            <div><dt class="font-semibold">Place ID</dt><dd>{{ $placePresent ? 'Girildi' : 'Bekleniyor' }}</dd></div>
            <div><dt class="font-semibold">Son başarılı istek</dt><dd>{{ $time($status['last_success_at'] ?? null) }}</dd></div>
            <div><dt class="font-semibold">Bugünkü istek</dt><dd>{{ ($status['day'] ?? null) === now()->toDateString() ? $status['calls'] : 0 }} / {{ $settings['daily_limit'] }}</dd></div>
            <div><dt class="font-semibold">Son hata</dt><dd>{{ ($status['last_error'] ?? null) ? $status['last_error'].' · '.$time($status['last_error_at'] ?? null) : '—' }}</dd></div>
        </dl>
    </x-filament::section>
    <form wire:submit="save" class="kristal-admin-stack">
        {{ $this->form }}
        <x-filament::button type="submit">Kaydet</x-filament::button>
    </form>
    @if($preview)
        <x-filament::section heading="Ön izleme · Google Maps">
            <p>{{ $preview['name'] }} · {{ $preview['rating'] }} / 5 · {{ $preview['count'] }} değerlendirme</p>
            <ul class="kristal-admin-list">
                @forelse($preview['reviews'] as $review)
                    <li><strong>{{ $review['author'] }}</strong> · {{ $review['rating'] }} yıldız · {{ $review['date'] }}<br>{{ $review['text'] }}</li>
                @empty
                    <li>Seçilen yıldız gruplarında yorum dönmedi.</li>
                @endforelse
            </ul>
        </x-filament::section>
    @endif
</x-filament-panels::page>
