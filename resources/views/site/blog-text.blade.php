@foreach(preg_split('/\R\h*\R/u', trim((string) $copy), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
    @php($parts = array_map('trim', explode('•', $paragraph)))
    @if(count($parts) > 2 || (count($parts) > 1 && $parts[0] === ''))
        @if($parts[0] !== '')<p>{!! nl2br(e($parts[0])) !!}</p>@endif
        <ul class="bullet-list">
            @foreach(array_filter(array_slice($parts, 1), 'strlen') as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    @else
        <p>{!! nl2br(e($paragraph)) !!}</p>
    @endif
@endforeach
