@if($slides->isNotEmpty())
@php($sectionCover = $site->cover($section))
<section class="hero" aria-label="{{ $section->title === 'Ana Sayfa Slaytları' ? $site->text('slider_name') : $section->title }}" data-slider>
    @foreach($slides as $slide)
        <div class="hero-slide" data-slide id="slayt-{{ $slide->slug }}" @unless($loop->first) hidden @endunless>
            @if($image = $sectionCover ?? $site->cover($slide))
                <picture>
                    @if(! $sectionCover && $slide->cover() === 'site/images/hero.webp' && empty($slide->meta['library_cover']))
                        <source media="(max-width: 535px)" srcset="{{ $site->asset('site/images/hero-mobile.webp') }}">
                        <source media="(max-width: 1024px)" srcset="{{ $site->asset('site/images/hero-tablet.webp') }}">
                    @endif
                    <img class="hero-image" src="{{ $image }}" width="1920" height="640" alt="{{ $site->coverAlt($sectionCover ? $section : $slide) }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                </picture>
            @endif
            <div class="container hero-inner">
                <div class="hero-copy">
                    <p class="hero-kicker">{{ $section->meta['kicker'] ?? $slide->meta['kicker'] ?? '' }}</p>
                    <{{ $loop->first ? 'h1' : 'h2' }} class="hero-title">{{ ($section->meta['shared_title'] ?? false) ? $section->title : $slide->title }} <span>{{ $slide->meta['accent'] ?? '' }}</span></{{ $loop->first ? 'h1' : 'h2' }}>
                    @if($excerpt = $section->excerpt ?? $slide->excerpt)<p class="hero-text">{{ $excerpt }}</p>@endif
                    <div class="hero-actions">
                        @include('site.action', ['section' => (filled($section->meta['link'] ?? null) && filled($section->meta['button'] ?? null)) ? $section : $slide, 'style' => 'button-primary'])
                        @if(($slide->meta['secondary_button'] ?? null) && $site->canLink($slide->meta['secondary_link'] ?? ''))
                            <a class="button button-secondary" href="{{ $site->link($slide->meta['secondary_link']) }}"><x-site-icon name="circle-arrow-right" />{{ $slide->meta['secondary_button'] }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @if($slides->count() > 1)
        <div class="slider-dots" role="group" aria-label="{{ $site->text('slide_controls') }}" hidden>
            @foreach($slides as $slide)
                <button type="button" aria-label="{{ $site->text('show_slide', [':name' => $slide->label()]) }}" aria-controls="slayt-{{ $slide->slug }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-slide-button="{{ $loop->index }}"></button>
            @endforeach
        </div>
    @endif
</section>
@elseif($section->excerpt || $section->cover() || ($section->meta['button'] ?? null))
    <section class="section">
        <div class="container">
            @include('site.section-heading')
            @include('site.home.section-cover')
            <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
        </div>
    </section>
@endif
