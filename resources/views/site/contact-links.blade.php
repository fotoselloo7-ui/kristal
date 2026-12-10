<ul class="contact-links">
    @foreach(['phone', 'mobile'] as $field)
        @if($number = $site->setting($field))
            <li><x-site-icon name="phone" /><a href="tel:{{ $site->telephone($number) }}">{{ $number }}</a></li>
        @endif
    @endforeach
    @if($chat = $site->whatsappUrl())
        <li><x-site-icon name="whatsapp" /><a href="{{ $chat }}" target="_blank" rel="noopener noreferrer">WhatsApp · {{ $site->setting('whatsapp') }}</a></li>
    @endif
    @if($email = $site->setting('email'))<li><x-site-icon name="mail" /><a href="mailto:{{ $email }}">{{ $email }}</a></li>@endif
    @if($address = $site->setting('address'))<li><x-site-icon name="map-pin" /><span>{{ $address }}</span></li>@endif
</ul>
