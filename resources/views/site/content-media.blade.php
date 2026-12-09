@if($record->meta['gallery'] ?? [])
    <h2>{{ $site->text('gallery') }}</h2>
    <div class="media-gallery">
        @foreach($record->meta['gallery'] as $image)
            @if($url = $site->libraryImage($image['media_id'] ?? null) ?? $site->media($image['file'] ?? null))
                <img src="{{ $url }}" width="512" height="304" loading="lazy" decoding="async" alt="{{ $image['alt'] ?? $site->libraryAlt($image['media_id'] ?? null) ?? '' }}">
            @endif
        @endforeach
    </div>
@endif
@if($url = $site->media($record->meta['pdf'] ?? null))
    <h2>{{ $site->text('document') }}</h2>
    <p><a class="text-link" href="{{ $url }}">{{ $site->text('open_pdf') }}</a></p>
@endif
@if(($video = $record->meta['video'] ?? null) && str_starts_with($video, 'https://'))
    <h2>{{ $site->text('video') }}</h2>
    <p><a class="text-link" href="{{ $video }}" rel="noopener noreferrer">{{ $site->text('watch') }}</a></p>
@endif
