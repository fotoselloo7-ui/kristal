@php
    $key = $position.'_logo';
    $uploaded = $site->appearance->customImage($key);
@endphp
<img @class(['stock-logo' => ! $uploaded])
    src="{{ $uploaded ?? $site->asset(\App\Support\BrandAppearance::DEFAULT_IMAGES[$key]) }}"
    @unless($uploaded) width="612" height="152" @endunless
    alt="{{ $site->setting('title', 'Kristal Group') }}">
