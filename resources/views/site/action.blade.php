@if(($section->meta['button'] ?? null) && $site->canLink($section->meta['link'] ?? ''))
    <a class="button {{ $style ?? 'button-outline' }}" href="{{ $site->link($section->meta['link']) }}">
        @isset($icon)<x-site-icon :name="$icon" />@endisset
        {{ $section->meta['button'] }}
        <x-site-icon name="arrow-right" />
    </a>
@endif
