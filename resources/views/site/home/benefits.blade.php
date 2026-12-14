@php($benefits = $site->records('benefit')->filter(fn ($item) => ($item->meta['placement'] ?? '') === 'benefits'))
@php($hasIntro = ! in_array($section->title, ['Avantajlar', 'Advantages', 'Vorteile', 'Преимущества', 'المزايا'], true) || $section->excerpt || $site->cover($section) || ($section->meta['button'] ?? null) || ($section->meta['kicker'] ?? null))
@if($benefits->isNotEmpty() || $hasIntro)
<section class="benefits" aria-label="{{ $section->title }}">
    @if($hasIntro)
        <div class="container section-extra">
            @include('site.section-heading')
            @include('site.home.section-cover')
            <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
        </div>
    @endif
    @if($benefits->isNotEmpty())
    <ul class="container benefit-grid">
        @foreach($benefits as $item)
            <li>
                @if(in_array($item->meta['icon'] ?? '', config('kristal.icons'), true))<x-site-icon :name="$item->meta['icon']" />@endif
                <strong>{{ $item->title }}</strong>
                @if($item->meta['subtitle'] ?? null)<span>{{ $item->meta['subtitle'] }}</span>@endif
            </li>
        @endforeach
    </ul>
    @endif
</section>
@endif
