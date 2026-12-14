<article class="content-card content-card--{{ $item->type }}">
    <a href="{{ $site->link($site->recordPath($item)) }}" class="card-link">
        @if($image = $site->cover($item))
            <img src="{{ $image }}" width="512" height="304" alt="{{ $site->coverAlt($item) }}"
                @if($priorityImage ?? false) fetchpriority="high" @else loading="lazy" @endif decoding="async">
        @endif
        <div class="card-caption">
            @if(in_array($item->meta['icon'] ?? '', config('kristal.icons'), true))
                <x-site-icon :name="$item->meta['icon']" class="card-icon" />
            @endif
            <h3 style="--chars:{{ mb_strlen($item->label()) }}">{{ $item->title }}@if($item->meta['subtitle'] ?? null)<span>{{ $item->meta['subtitle'] }}</span>@endif</h3>
            <x-site-icon name="arrow-right" class="card-arrow" />
        </div>
    </a>
</article>
