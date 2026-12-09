<section class="cta">
    @if($image = $site->cover($section))
        <img class="cta-image" src="{{ $image }}" width="1600" height="360" alt="" loading="lazy" decoding="async">
    @endif
    <div class="container cta-inner">
        <x-site-icon name="snowflake" class="cta-decoration" />
        <div class="cta-copy">
            @if($section->meta['kicker'] ?? null)<p class="cta-kicker">{{ $section->meta['kicker'] }}</p>@endif
            <h2>{{ $section->title }}</h2>
            @if($section->excerpt)<p>{{ $section->excerpt }}</p>@endif
        </div>
        <div class="section-action">@include('site.action', ['style' => 'button-primary', 'icon' => 'calendar-days'])</div>
    </div>
</section>
