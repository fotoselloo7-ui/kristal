@php
    $inquiry = $getRecord();
    $project = $inquiry->project ?? [];
    $labels = \App\Support\SiteLanguages::dictionary('tr');
@endphp
<div class="kristal-admin-details">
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
    <h3>Proje belgeleri</h3>
    <ul class="kristal-admin-list">
        @forelse($inquiry->attachments ?? [] as $file)
            <li><a href="{{ route('filament.admin.inquiries.document', [$inquiry, $file['id']]) }}">{{ $file['name'] }}</a>
                <span>({{ number_format($file['size'] / 1024, 1, ',', '.') }} KB)</span></li>
        @empty
            <li>Belge eklenmemiş.</li>
        @endforelse
    </ul>
    <h3>Durum geçmişi</h3>
    <ol class="kristal-admin-list">
        @forelse($inquiry->status_history ?? [] as $entry)
            <li>{{ $inquiry->statuses()[$entry['status']] ?? $entry['status'] }}
                @if($entry['at']) · {{ \Illuminate\Support\Carbon::parse($entry['at'])->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}@endif
                @if(isset($entry['user_id'])) · Yönetici #{{ $entry['user_id'] }}@endif
            </li>
        @empty
            <li>{{ $inquiry->statuses()[$inquiry->status] ?? $inquiry->status }}</li>
        @endforelse
    </ol>
</div>
