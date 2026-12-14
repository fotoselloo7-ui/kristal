<!doctype html>
<html lang="{{ $site->locale }}"@if(\App\Support\SiteLanguages::direction($site->locale) === 'rtl') dir="rtl"@endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @php
        $search = \App\Support\SiteSeo::forPage($site, $seoRecord ?? null);
        $metaDescription = $search['seo_description'] ?? \App\Support\SiteSeo::description($site, $seoRecord ?? null, $description ?? null, $title ?? null);
        $excludeFromIndex = ($search['noindex'] ?? false) || \App\Support\SiteSeo::emptyCollection($site, $site->path, $seoRecord ?? null);
        $pageTitle = $search['seo_title'] ?? $title ?? null;
        $brandTitle = $site->setting('title', 'Kristal Group');
        $standaloneTitle = ($seoRecord ?? null)?->type === 'post' && isset($search['seo_title']);
    @endphp
    <title>{{ $standaloneTitle ? $pageTitle : implode(' | ', array_filter([$pageTitle, $brandTitle])) }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if($site->preview || ($noindex ?? false) || $excludeFromIndex || (! config('kristal.indexing') && app()->isProduction()))
        <meta name="robots" content="noindex,nofollow">
    @endif
    @unless($site->preview || ($noindex ?? false))
        @php($canonical = $site->seoLink($search['canonical'] ?? $site->path, canonical: isset($search['canonical'])))
        <link rel="canonical" href="{{ $canonical }}">
        @if(! $excludeFromIndex && $canonical === $site->seoLink($site->path))
            @php($alternates = $site->languageLinks($seoRecord ?? null, indexedOnly: true))
            @foreach($alternates as $locale => $language)
                <link rel="alternate" hreflang="{{ $locale }}" href="{{ $language['href'] }}">
                @if($locale === 'tr' && count($alternates) > 1)
                    <link rel="alternate" hreflang="x-default" href="{{ $language['href'] }}">
                @endif
            @endforeach
        @endif
        <meta property="og:locale" content="{{ $site->locale }}_{{ $site->language['flag'] ?? strtoupper($site->locale) }}">
        <meta property="og:type" content="{{ $ogType ?? 'website' }}">
        <meta property="og:title" content="{{ $search['og_title'] ?? $search['seo_title'] ?? $title ?? $site->setting('title', 'Kristal Group') }}">
        <meta property="og:description" content="{{ $search['og_description'] ?? $metaDescription }}">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:image" content="{{ $site->libraryImage($search['og_media_id'] ?? null) ?? $site->media($search['og_image'] ?? null) ?? $ogImage ?? $site->asset('site/images/og.webp') }}">
        @if($ogAlt = $search['og_alt'] ?? $site->libraryAlt($search['og_media_id'] ?? null))
            <meta property="og:image:alt" content="{{ $ogAlt }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">
    @endunless
    <link rel="icon" href="{{ $site->appearance->customImage('favicon') ?? $site->asset(\App\Support\BrandAppearance::DEFAULT_IMAGES['favicon']) }}">
    {{-- Preload the fonts used above the fold so text does not reflow after first paint. --}}
    @foreach(['latin-400', 'latin-ext-400', 'latin-700', 'latin-ext-700'] as $font)
        <link rel="preload" href="{{ $site->asset('site/fonts/poppins-'.$font.'-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @endforeach
    <link rel="stylesheet" href="{{ $site->asset('site/site.css') }}">
    @stack('styles')
    @if($brandStyles = $site->appearance->siteCss())
        <style>:root { {{ $brandStyles }} }</style>
    @endif
    <script src="{{ $site->asset('site/site.js') }}" defer></script>
    @unless($site->preview || ($noindex ?? false) || $excludeFromIndex)
        @foreach(array_filter([$schema ?? null, $faqSchema ?? null, $breadcrumbs ?? null]) as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endunless
</head>
<body @hasSection('body_class') class="@yield('body_class')" @endif>
{!! file_get_contents(public_path('site/icons.svg')) !!}
<a class="skip-link" href="#ana-icerik">{{ $site->text('skip') }}</a>
@include('site.header')
<main id="ana-icerik">@yield('content')</main>
@include('site.footer')
@include('site.whatsapp-float')
@php($tracking = $site->trackingIds())
@if($tracking || $site->measuresInteractions())
    <section class="cookie-consent" aria-label="{{ $site->text('cookies') }}" data-analytics="{{ $tracking['analytics'] ?? '' }}" data-ads="{{ $tracking['ads'] ?? '' }}"
        @if($site->measuresInteractions())
            data-metrics="{{ route('site.metrics') }}" data-csrf="{{ csrf_token() }}"
            data-quote="{{ $site->link('/teklif') }}" data-contact="{{ $site->link('/iletisim') }}"
        @endif hidden>
        <p>{{ $site->text('cookie_notice') }}</p>
        <div>
            <button class="button button-outline" type="button" data-consent-choice="denied">{{ $site->text('deny') }}</button>
            <button class="button button-primary" type="button" data-consent-choice="granted">{{ $site->text('allow') }}</button>
        </div>
    </section>
@endif
</body>
</html>
