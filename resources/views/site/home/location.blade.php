@if($site->map()['show_home'])
<section class="section location-section{{ $site->map()['embed_url'] ? ' map-to-footer' : '' }}" id="konum">
    <div class="container">
        @include('site.section-heading')
        <div class="location-grid">
            <div class="page-panel location-info">
                <h3>{{ $site->setting('title', 'Kristal Group') }}</h3>
                @if($company = $site->setting('company'))<p>{{ $company }}</p>@endif
                @include('site.contact-links')
                @if($site->canLink('/iletisim'))<a class="button button-outline button-small" href="{{ $site->link('/iletisim') }}">{{ $site->text('search_contact') }} <x-site-icon name="arrow-right" /></a>@endif
            </div>
            @include('site.map', ['mapOnly' => true])
        </div>
    </div>
</section>
@endif
