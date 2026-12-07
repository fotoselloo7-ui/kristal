<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="{{ $site->link('/') }}"><img src="{{ $site->asset('site/images/logo.webp') }}" width="612" height="152" alt="Kristal Group"></a>
            <p>{{ $site->setting('company') }}</p>
            <p>{{ $site->setting('description') }}</p>
        </div>
        <nav aria-label="Hızlı menü">
            <h2>Hızlı Menü</h2>
            @foreach($site->records('menu') as $item)
                <a href="{{ $site->link($item->meta['link'] ?? '/') }}"><x-site-icon name="chevron-right" />{{ $item->title }}</a>
            @endforeach
        </nav>
        <nav aria-label="Hizmet alanlarımız">
            <h2>Hizmet Alanlarımız</h2>
            @foreach($site->records('service')->take(8) as $item)
                <a href="{{ $site->link($site->recordPath($item)) }}"><x-site-icon name="chevron-right" />{{ $item->label() }}</a>
            @endforeach
        </nav>
        <div class="footer-contact">
            <h2>İletişim Bilgileri</h2>
            @if($address = $site->setting('address')) <p><x-site-icon name="map-pin" />{{ $address }}</p> @endif
            @foreach(['phone', 'mobile'] as $field)
                @if($number = $site->setting($field))
                    <a href="tel:{{ $site->telephone($number) }}"><x-site-icon name="phone" />{{ $number }}</a>
                @endif
            @endforeach
            @if($email = $site->setting('email')) <a href="mailto:{{ $email }}"><x-site-icon name="mail" />{{ $email }}</a> @endif
            @if($domain = $site->setting('domain')) <a href="https://{{ $domain }}"><x-site-icon name="globe" />{{ $domain }}</a> @endif
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <small>© {{ $site->preview ? '2026' : now()->year }} {{ $site->setting('title', 'Kristal Group') }}. Tüm hakları saklıdır.</small>
            <nav aria-label="Alt bağlantılar">
                @foreach($site->records('legal') as $record)
                    <a href="{{ $site->link($site->recordPath($record)) }}">{{ $record->title }}</a>
                @endforeach
                @if($site->trackingIds())<button class="footer-button" type="button" data-consent-settings>Çerez Tercihleri</button>@endif
                <a href="{{ $site->link('/site-haritasi') }}">Site Haritası</a>
            </nav>
        </div>
    </div>
</footer>
