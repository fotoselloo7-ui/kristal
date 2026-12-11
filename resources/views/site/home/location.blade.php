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
                <div class="location-actions">
                    @foreach(['phone', 'mobile'] as $field)
                        @if($number = $site->setting($field))<a href="tel:{{ $site->telephone($number) }}" aria-label="{{ $site->text('phone') }}: {{ $number }}"><span><x-site-icon name="phone" /></span>{{ $site->text('phone') }}</a>@endif
                    @endforeach
                    @if($chat = $site->whatsappUrl())<a href="{{ $chat }}" target="_blank" rel="noopener noreferrer"><span><x-site-icon name="whatsapp" /></span>WhatsApp</a>@endif
                    @if($email = $site->setting('email'))<a href="mailto:{{ $email }}" aria-label="{{ $site->text('email') }}: {{ $email }}"><span><x-site-icon name="mail" /></span>{{ $site->text('email') }}</a>@endif
                    @if($site->canLink('/iletisim'))<a href="{{ $site->link('/iletisim') }}"><span><x-site-icon name="message-circle" /></span>{{ $site->text('search_contact') }}</a>@endif
                </div>
            </div>
            @include('site.map', ['mapOnly' => true])
        </div>
    </div>
</section>
@endif
