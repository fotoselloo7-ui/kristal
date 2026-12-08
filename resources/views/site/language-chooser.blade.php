@php($choices = ($noindex ?? false) ? [] : $site->languageLinks($seoRecord ?? null))
@if(count($choices) > 1)
    <details class="language-chooser">
        <summary class="nav-link" aria-label="{{ $site->text('language') }}">
            <x-site-icon name="globe" /> {{ strtoupper($site->locale) }}
        </summary>
        <ul>
            @foreach($choices as $code => $choice)
                <li><a lang="{{ $code }}" hreflang="{{ $code }}" href="{{ $choice['href'] }}"
                    @if($code === $site->locale) aria-current="true" @endif>
                    <span aria-hidden="true">{{ mb_chr(127462 + ord($choice['flag'][0]) - 65).mb_chr(127462 + ord($choice['flag'][1]) - 65) }}</span>
                    {{ $choice['name'] }}
                </a></li>
            @endforeach
        </ul>
    </details>
@endif
