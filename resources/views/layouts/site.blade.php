<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($search = \App\Support\SiteSeo::forPage($site, $seoRecord ?? null))
    <title>{{ isset($search['seo_title']) ? $search['seo_title'].' | ' : (isset($title) ? $title.' | ' : '') }}{{ $site->setting('title', 'Kristal Group') }}</title>
    <meta name="description" content="{{ $search['seo_description'] ?? $description ?? $site->setting('description') }}">
    @if($site->preview || ($noindex ?? false) || ($search['noindex'] ?? false))
        <meta name="robots" content="noindex,nofollow">
    @endif
    @unless($site->preview || ($noindex ?? false))
        @php($canonical = $site->link($search['canonical'] ?? $site->path, false))
        <link rel="canonical" href="{{ $canonical }}">
        <link rel="alternate" hreflang="tr" href="{{ $canonical }}">
        <meta property="og:locale" content="tr_TR">
        <meta property="og:type" content="{{ $ogType ?? 'website' }}">
        <meta property="og:title" content="{{ $search['seo_title'] ?? $title ?? $site->setting('title', 'Kristal Group') }}">
        <meta property="og:description" content="{{ $search['seo_description'] ?? $description ?? $site->setting('description') }}">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:image" content="{{ $site->libraryImage($search['og_media_id'] ?? null) ?? $site->media($search['og_image'] ?? null) ?? $ogImage ?? $site->asset('site/images/og.webp') }}">
    @endunless
    <link rel="icon" href="{{ $site->appearance->customImage('favicon') ?? $site->asset(\App\Support\BrandAppearance::DEFAULT_IMAGES['favicon']) }}">
    <link rel="stylesheet" href="{{ $site->asset('site/site.css') }}">
    @stack('styles')
    @if($brandStyles = $site->appearance->siteCss())
        <style>:root { {{ $brandStyles }} }</style>
    @endif
    <script src="{{ $site->asset('site/site.js') }}" defer></script>
    @isset($schema)
        @unless($site->preview)
            <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endunless
    @endisset
</head>
<body>
{!! file_get_contents(public_path('site/icons.svg')) !!}
<a class="skip-link" href="#ana-icerik">Ana içeriğe geç</a>
@include('site.header')
<main id="ana-icerik">@yield('content')</main>
@include('site.footer')
@if($tracking = $site->trackingIds())
    <section class="cookie-consent" aria-label="Çerez tercihleri" data-analytics="{{ $tracking['analytics'] ?? '' }}" data-ads="{{ $tracking['ads'] ?? '' }}" hidden>
        <p>İzin verirseniz etkin olan analiz ve reklam araçları bu sitedeki kullanım bilgilerini işler.</p>
        <div>
            <button class="button button-outline" type="button" data-consent-choice="denied">Reddet</button>
            <button class="button button-primary" type="button" data-consent-choice="granted">İzin ver</button>
        </div>
    </section>
@endif
</body>
</html>
