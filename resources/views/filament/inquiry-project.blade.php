@php
    $inquiry = $getRecord();
    $project = $inquiry->project ?? [];
    $labels = \App\Support\SiteLanguages::dictionary('tr');
@endphp
<div class="kristal-admin-details">
    <section class="kristal-inquiry-card">
        <h3>Gönderen ve iletişim</h3>
        <dl>
            @foreach(['name' => 'Gönderen', 'company' => 'Firma', 'email' => 'E-posta', 'phone' => 'Telefon'] as $key => $label)
                <div><dt>{{ $label }}</dt><dd>{{ $inquiry->{$key} ?: '—' }}</dd></div>
            @endforeach
        </dl>
    </section>
    <section class="kristal-inquiry-card">
        <h3>Kaynak ve bildirim</h3>
        <dl>
            <div><dt>Talep numarası</dt><dd>{{ $inquiry->reference ?? 'KG-'.$inquiry->id }}</dd></div>
            <div><dt>Geldiği sayfa</dt><dd>{{ \App\Models\Inquiry::SOURCES[$inquiry->source] ?? '—' }}</dd></div>
            @if($project['product_title'] ?? null)<div><dt>Ürün</dt><dd>{{ $project['product_title'] }}</dd></div>@endif
            <div><dt>E-posta bildirimi</dt><dd>{{ \App\Models\Inquiry::NOTIFICATIONS[$inquiry->notification_status] ?? '—' }}@if($inquiry->notification_error) · {{ $inquiry->notification_error }}@endif</dd></div>
            <div><dt>Deneme sayısı</dt><dd>{{ $inquiry->notification_attempts }}</dd></div>
        </dl>
    </section>
    <section class="kristal-inquiry-card">
        <h3>{{ $inquiry->subject ?: 'Mesaj' }}</h3>
        <p class="kristal-inquiry-message">{{ $inquiry->message ?: 'Mesaj eklenmemiş.' }}</p>
    </section>
    @if($inquiry->replies)
    <section class="kristal-inquiry-card">
        <h3>Gönderilen yanıtlar</h3>
        <ol class="kristal-admin-list">
            @foreach($inquiry->replies as $reply)
                <li><p class="kristal-inquiry-message">{{ $reply['body'] }}</p>
                    <span>{{ \Illuminate\Support\Carbon::parse($reply['at'])->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}</span></li>
            @endforeach
        </ol>
    </section>
    @endif
    @if($inquiry->kind === 'quote')
    <section class="kristal-inquiry-card">
    <h3>Proje bilgileri · {{ $inquiry->reference ?? 'KG-'.$inquiry->id }}</h3>
    <dl>
        @foreach(\App\Support\ProjectQuote::FIELDS as $field)
            @php($value = $project[$field] ?? null)
            <div>
                <dt>{{ $labels['quote_'.$field] }}</dt>
                <dd>{{ match ($field) {
                    'service' => $project['service_title'] ?? $value ?? '—',
                    'project_type' => $labels['quote_type_'.$value] ?? '—',
                    default => $value ?? '—',
                } }}</dd>
            </div>
        @endforeach
    </dl>
    </section>
    <section class="kristal-inquiry-card">
    <h3>Proje belgeleri</h3>
    <ul class="kristal-admin-list">
        @forelse($inquiry->attachments ?? [] as $file)
            <li><a href="{{ route('filament.admin.inquiries.document', [$inquiry, $file['id']]) }}">{{ $file['name'] }}</a>
                <span>({{ number_format($file['size'] / 1024, 1, ',', '.') }} KB)</span></li>
        @empty
            <li>Belge eklenmemiş.</li>
        @endforelse
    </ul>
    </section>
    <section class="kristal-inquiry-card">
    <h3>Durum geçmişi</h3>
    <ol class="kristal-admin-list">
        @forelse($inquiry->status_history ?? [] as $entry)
            <li>{{ $inquiry->statuses()[$entry['status']] ?? $entry['status'] }}
                @if($entry['at'] ?? null) · {{ \Illuminate\Support\Carbon::parse($entry['at'])->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}@endif
                @if(isset($entry['user_id'])) · Yönetici #{{ $entry['user_id'] }}@endif
            </li>
        @empty
            <li>{{ $inquiry->statuses()[$inquiry->status] ?? $inquiry->status }}</li>
        @endforelse
    </ol>
    </section>
    @endif
</div>
