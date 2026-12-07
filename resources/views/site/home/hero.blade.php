@if($slides->isNotEmpty())
<section class="hero" aria-label="Endüstriyel soğutma çözümleri" data-slider>
    @foreach($slides as $slide)
        <div class="hero-slide" data-slide id="slayt-{{ $slide->slug }}" @unless($loop->first) hidden @endunless>
            @if($image = $site->cover($slide))
                <picture>
                    @if($slide->cover() === 'site/images/hero.webp' && empty($slide->meta['library_cover']))
                        <source media="(max-width: 535px)" srcset="{{ $site->asset('site/images/hero-mobile.webp') }}">
                        <source media="(max-width: 1024px)" srcset="{{ $site->asset('site/images/hero-tablet.webp') }}">
                    @endif
                    <img class="hero-image" src="{{ $image }}" width="1920" height="640" alt="{{ $slide->meta['alt'] ?? '' }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                </picture>
            @endif
            <div class="container hero-inner">
                <div class="hero-copy">
                    <p class="hero-kicker">{{ $slide->meta['kicker'] ?? '' }}</p>
                    <{{ $loop->first ? 'h1' : 'h2' }} class="hero-title">{{ $slide->title }} <span>{{ $slide->meta['accent'] ?? '' }}</span></{{ $loop->first ? 'h1' : 'h2' }}>
                    @if($slide->excerpt)<p class="hero-text">{{ $slide->excerpt }}</p>@endif
                    <div class="hero-actions">
                        @include('site.action', ['section' => $slide, 'style' => 'button-primary'])
                        @if(($slide->meta['secondary_button'] ?? null) && ($slide->meta['secondary_link'] ?? null))
                            <a class="button button-secondary" href="{{ $site->link($slide->meta['secondary_link']) }}"><x-site-icon name="circle-arrow-right" />{{ $slide->meta['secondary_button'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @if($slides->count() > 1)
        <div class="slider-dots" role="group" aria-label="Slayt seçimi" hidden>
            @foreach($slides as $slide)
                <button type="button" aria-label="{{ $slide->label() }} slaytını göster" aria-controls="slayt-{{ $slide->slug }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-slide-button="{{ $loop->index }}"></button>
            @endforeach
        </div>
    @endif
</section>
@endif
