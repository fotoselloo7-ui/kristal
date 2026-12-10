@php($reviewSettings = \App\Support\GoogleReviews::settings($site->preview))
@if($reviewSettings['show_home'] && $site->locale === 'tr')
@php($ownReviews = ! $site->preview && $reviewSettings['source'] === 'manual' ? \App\Support\CustomerReviews::published($reviewSettings['manual_count']) : [])
<section class="section reviews-section" id="yorumlar">
    <div class="container">
        @include('site.section-heading')
        @if($ownReviews !== [])
            @include('site.reviews-manual', ['reviews' => $ownReviews])
        @elseif(! $site->preview && $reviewSettings['source'] === 'google' && \App\Support\GoogleReviews::ready())
            <div class="reviews-live" data-reviews="{{ route('site.reviews') }}" data-loading="{{ $site->text('reviews_loading') }}"></div>
        @endif
        <div class="section-action">
            <a class="button button-outline button-small" href="{{ $site->map()['business_url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('reviews_all') }} <x-site-icon name="arrow-right" /></a>
        </div>
    </div>
</section>
@endif
