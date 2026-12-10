@if($image = $site->cover($section))
    <figure class="section-cover">
        <img src="{{ $image }}" width="1280" height="720" alt="{{ $site->coverAlt($section) }}" loading="lazy" decoding="async">
    </figure>
@endif
