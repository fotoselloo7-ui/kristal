@php($map = $site->map())
<div class="location-map">
    @if($map['embed_url'])
        <div class="map-frame" style="--map-height:{{ $map['height'] }}px;--map-height-mobile:{{ $map['height_mobile'] }}px">
            <p class="map-fallback">{{ $site->text('map_fallback') }} <a class="text-link" href="{{ $map['business_url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('map_open') }}</a></p>
            @if($map['tiles'])
                <iframe data-src="{{ $map['embed_url'] }}" title="{{ $map['title'] }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                <noscript><iframe src="{{ $map['embed_url'] }}" title="{{ $map['title'] }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></noscript>
                <a class="map-still" href="{{ $map['business_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $site->text('map_open') }}">
                    @foreach($map['tiles'] as $tile)
                        <img src="{{ $tile['url'] }}" width="256" height="256" alt="" loading="lazy" style="left:calc(50% + {{ $tile['left'] }}px);top:calc(50% + {{ $tile['top'] }}px)">
                    @endforeach
                    <span class="map-marker"><x-site-icon name="map-pin" /><b>Kristal Group</b></span>
                </a>
                <a class="map-credit" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">© OpenStreetMap</a>
            @else
                <iframe src="{{ $map['embed_url'] }}" title="{{ $map['title'] }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
            @endif
        </div>
    @endif
    @if(empty($mapOnly) || ! $map['embed_url'])
    <div class="map-actions">
        <a class="button button-outline button-small" href="{{ $map['business_url'] }}" target="_blank" rel="noopener noreferrer"><x-site-icon name="map-pin" />{{ $site->text('map_open') }}</a>
        <a class="button button-outline button-small" href="{{ $map['directions_url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('map_directions') }} <x-site-icon name="arrow-right" /></a>
    </div>
    <p class="map-privacy">{{ $site->text('map_privacy') }}</p>
    @endif
</div>
