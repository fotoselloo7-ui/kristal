<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="{{ $site->link('/') }}">@include('site.brand-image', ['position' => 'footer'])</a>
            <p><bdi>{{ $site->setting('company') }}</bdi></p>
            <p>{{ $site->setting('description') }}</p>
            @include('site.social-links', ['class' => 'footer-social'])
        </div>
        <nav aria-label="{{ $site->locale === 'tr' ? 'Hızlı menü' : $site->text('quick') }}">
            <h2>{{ $site->text('quick') }}</h2>
            @foreach($site->records('menu') as $item)
                @continue(! $site->canLink($item->meta['link'] ?? '/'))
                <a href="{{ $site->link($item->meta['link'] ?? '/') }}"><x-site-icon name="chevron-right" />{{ $item->title }}</a>
            @endforeach
            @if($site->locale === 'tr')<a href="{{ $site->link('/destek') }}"><x-site-icon name="chevron-right" />Teknik Destek</a>@endif
        </nav>
        <nav aria-label="{{ $site->locale === 'tr' ? 'Hizmet alanlarımız' : $site->text('footer_services') }}">
            <h2>{{ $site->text('footer_services') }}</h2>
            @foreach($site->records('service')->take(8) as $item)
                <a href="{{ $site->link($site->recordPath($item)) }}"><x-site-icon name="chevron-right" />{{ $item->label() }}</a>
            @endforeach
        </nav>
        <div class="footer-contact">
            <h2>{{ $site->text('footer_contact') }}</h2>
            @if($address = $site->setting('address')) <p><x-site-icon name="map-pin" />{{ $address }}</p> @endif
            @foreach(['phone', 'mobile'] as $field)
                @if($number = $site->setting($field))
                    <a href="tel:{{ $site->telephone($number) }}"><x-site-icon name="phone" /><bdi>{{ $number }}</bdi></a>
                @endif
            @endforeach
            @if($email = $site->setting('email')) <a href="mailto:{{ $email }}"><x-site-icon name="mail" />{{ $email }}</a> @endif
            @if($domain = $site->setting('domain')) <a href="https://{{ $domain }}"><x-site-icon name="globe" />{{ $domain }}</a> @endif
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <small>© {{ $site->preview ? '2026' : now()->year }} {{ $site->setting('title', 'Kristal Group') }}. {{ $site->text('rights') }}</small>
            <nav aria-label="{{ $site->text('footer_nav') }}">
                @foreach($site->records('legal') as $record)
                    <a href="{{ $site->link($site->recordPath($record)) }}">{{ $record->title }}</a>
                @endforeach
                @if($site->trackingIds() || $site->measuresInteractions())<button class="footer-button" type="button" data-consent-settings>{{ $site->text('cookies') }}</button>@endif
                @if($credit = $site->footerCredit())
                    @if($credit['url'])
                        <a class="footer-credit" href="{{ $credit['url'] }}" target="_blank" rel="noopener">{{ $credit['text'] }}</a>
                    @else
                        <span class="footer-credit">{{ $credit['text'] }}</span>
                    @endif
                @endif
            </nav>
        </div>
    </div>
</footer>
