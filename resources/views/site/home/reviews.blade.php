@php($reviewSettings = \App\Support\GoogleReviews::settings($site->preview))
@if($reviewSettings['show_home'] && $site->locale === 'tr')
<section class="section reviews-section" id="yorumlar">
    <div class="container">
        @include('site.section-heading')
        @if(! $site->preview && \App\Support\GoogleReviews::ready())
            <div class="reviews-live" data-reviews="{{ route('site.reviews') }}" data-loading="{{ $site->text('reviews_loading') }}"></div>
        @endif
        <div class="section-action">
            <a class="button button-outline button-small" href="{{ $site->map()['business_url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('reviews_all') }} <x-site-icon name="arrow-right" /></a>
        </div>
    </div>
</section>
@endif
