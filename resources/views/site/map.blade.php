@php($map = $site->map())
<div class="location-map">
    @if($map['embed_url'])
        <div class="map-frame" style="--map-height:{{ $map['height'] }}px;--map-height-mobile:{{ $map['height_mobile'] }}px">
            <p class="map-fallback">{{ $site->text('map_fallback') }} <a class="text-link" href="{{ $map['business_url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('map_open') }}</a></p>
            <iframe src="{{ $map['embed_url'] }}" title="{{ $map['title'] }}" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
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
