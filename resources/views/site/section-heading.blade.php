<div class="section-heading">
    @if($section->meta['kicker'] ?? null)<p class="kicker">{{ $section->meta['kicker'] }}</p>@endif
    <h2>{{ $section->title }}</h2>
    @if($section->excerpt)<p class="section-intro">{{ $section->excerpt }}</p>@endif
</div>
