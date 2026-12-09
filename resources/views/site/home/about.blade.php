<section class="about" id="kurumsal">
    @if($image = $site->cover($section))
        <figure class="about-photo">
            <img src="{{ $image }}" width="900" height="450" alt="{{ $site->coverAlt($section) }}" loading="lazy" decoding="async">
            @if($section->meta['illustrative'] ?? false)<figcaption>{{ $site->text('sample_building') }}</figcaption>@endif
        </figure>
    @endif
    <div class="about-content">
        <div class="about-copy">
            @if($section->meta['kicker'] ?? null)<p class="kicker">{{ $section->meta['kicker'] }}</p>@endif
            <h2>{{ $section->title }}</h2>
            @if($section->excerpt)<p class="about-intro">{{ $section->excerpt }}</p>@endif
            @php($benefits = $site->records('benefit')->filter(fn ($item) => ($item->meta['placement'] ?? '') === 'about'))
            @if($benefits->isNotEmpty())
                <ul class="about-benefits">
                    @foreach($benefits as $item)
                        <li>
                            @if(in_array($item->meta['icon'] ?? '', config('kristal.icons'), true))<x-site-icon :name="$item->meta['icon']" />@endif
                            <strong>{{ $item->title }}</strong>
                            <span>{{ $item->meta['subtitle'] ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
    </div>
</section>
