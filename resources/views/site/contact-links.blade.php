<div class="contact-links">
    <div class="contact-buttons">
        @foreach(['phone', 'mobile'] as $field)
            @if($number = $site->setting($field))
                <a href="tel:{{ $site->telephone($number) }}" aria-label="{{ $site->text('phone') }}: {{ $number }}"><x-site-icon name="phone" /><span>{{ $site->text('phone') }}</span></a>
            @endif
        @endforeach
        @if($chat = $site->whatsappUrl())
            <a href="{{ $chat }}" target="_blank" rel="noopener noreferrer"><x-site-icon name="whatsapp" /><span>WhatsApp</span></a>
        @endif
        @if($email = $site->setting('email'))
            <a href="mailto:{{ $email }}" aria-label="{{ $site->text('email') }}: {{ $email }}"><x-site-icon name="mail" /><span>{{ $site->text('button_email') }}</span></a>
        @endif
        @if(($directions ?? false) && ($route = $site->map()['directions_url'] ?? null))
            <a href="{{ $route }}" target="_blank" rel="noopener noreferrer"><x-site-icon name="map-pin" /><span>{{ $site->text('button_map') }}</span></a>
        @elseif($site->canLink('/iletisim'))
            <a href="{{ $site->link('/iletisim') }}"><x-site-icon name="message-circle" /><span>{{ $site->text('search_contact') }}</span></a>
        @endif
    </div>
    @if($address = $site->setting('address'))<p class="contact-address"><x-site-icon name="map-pin" /> {{ $address }}</p>@endif
</div>
