@if($image = $site->cover($section))
    <figure class="section-cover">
        <img src="{{ $image }}" width="1280" height="720" alt="{{ $site->coverAlt($section) }}" loading="lazy" decoding="async">
        @if($section->meta['illustrative'] ?? false)<figcaption class="visual-note">Temsili görsel</figcaption>@endif
    </figure>
@endif
