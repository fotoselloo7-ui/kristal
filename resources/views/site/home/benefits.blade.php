@php($benefits = $site->records('benefit')->filter(fn ($item) => ($item->meta['placement'] ?? '') === 'benefits'))
@if($benefits->isNotEmpty())
<section class="benefits" aria-label="{{ $section->title }}">
    <ul class="container benefit-grid">
        @foreach($benefits as $item)
            <li>
                @if(in_array($item->meta['icon'] ?? '', config('kristal.icons'), true))<x-site-icon :name="$item->meta['icon']" />@endif
                <strong>{{ $item->title }}</strong>
                @if($item->meta['subtitle'] ?? null)<span>{{ $item->meta['subtitle'] }}</span>@endif
            </li>
        @endforeach
    </ul>
</section>
@endif
