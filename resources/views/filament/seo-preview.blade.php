@php($record = $getRecord())
@if($record)
    @php($meta = $record->meta ?? [])
    @php($title = ($meta['seo_title'] ?? null) ?: $record->label().' | Kristal Group')
    @php($description = ($meta['seo_description'] ?? null) ?: \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($record->excerpt ?: $record->body ?: ''), 157))
    @php($url = rtrim((string) config('app.url'), '/').(array_key_exists($record->type, config('kristal.collections')) || str_ends_with($record->type, '-category') ? \App\Support\Site::pathFor($record) : ''))
    <div class="kristal-admin-details">
        <section class="kristal-inquiry-card">
            <h3>Arama sonucu ön izlemesi (temsili)</h3>
            <p><small>{{ $url }}</small></p>
            <p><strong>{{ \Illuminate\Support\Str::limit($title, 62) }}</strong></p>
            <p>{{ \Illuminate\Support\Str::limit($description, 160) }}</p>
            <p><small>Başlık {{ mb_strlen($title) }} karakter · açıklama {{ mb_strlen($description) }} karakter · kayıtlı değerlerden üretilir.</small></p>
        </section>
        <section class="kristal-inquiry-card">
            <h3>Sosyal paylaşım ön izlemesi (temsili)</h3>
            @php($image = (new \App\Support\Site)->media($meta['og_image'] ?? null) ?? (new \App\Support\Site)->cover($record))
            @if($image)<img src="{{ $image }}" alt="" style="width:100%;max-width:360px;aspect-ratio:1200/630;object-fit:cover;border-radius:8px">@endif
            <p><strong>{{ ($meta['og_title'] ?? null) ?: $title }}</strong></p>
            <p>{{ ($meta['og_description'] ?? null) ?: $description }}</p>
        </section>
    </div>
@endif
