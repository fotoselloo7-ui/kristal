@extends('layouts.subpage')
@section('page')
@php
    $blocks = array_values($record->meta['blocks'] ?? []);
    $commercial = in_array($record->type, ['service', 'product', 'application'], true);
    $cover = $site->cover($record);
    $toc = count($blocks) > 2;
@endphp
<article class="page-content service-detail @if($commercial) product-detail @endif">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a><span aria-hidden="true">/</span>
            <a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a>
        </nav>
        @if($noindex)<p class="notice">{{ $site->text('preview') }}</p>@endif
        @if($commercial)
            <div class="product-hero">
                @if($cover)
                    <figure class="product-visual">
                        <img src="{{ $cover }}" width="1280" height="720" alt="{{ $site->coverAlt($record) }}" fetchpriority="high" decoding="async">
                        @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('sample_image') }}</figcaption>@endif
                    </figure>
                @endif
                <div class="product-summary">
                    <p class="product-kicker">{{ $collectionName }}</p>
                    <header class="page-heading"><h1>{{ $record->label() }}</h1></header>
                    @if($record->excerpt)<p class="prose">{{ $record->excerpt }}</p>@endif
                    <div class="product-actions">@include('site.detail-actions')</div>
                </div>
            </div>
        @else
            <header class="page-heading">
                <h1>{{ $record->label() }}</h1>
                @if($record->excerpt)<p class="prose">{{ $record->excerpt }}</p>@endif
            </header>
            @if($cover)
                <figure class="page-cover">
                    <img src="{{ $cover }}" width="1280" height="720" alt="{{ $site->coverAlt($record) }}" fetchpriority="high">
                    @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('sample_image') }}</figcaption>@endif
                </figure>
            @endif
        @endif
        <div class="service-layout @if($toc) has-toc @endif">
            @if($toc)
                <nav class="page-panel detail-toc" aria-label="{{ $site->text('on_this_page') }}">
                    <p>{{ $site->text('on_this_page') }}</p>
                    <ol>
                        @foreach($blocks as $block)<li><a href="#bolum-{{ $loop->iteration }}">{{ $block['heading'] }}</a></li>@endforeach
                        @if($record->meta['faq'] ?? [])<li><a href="#sik-sorulanlar">{{ $site->text('faq') }}</a></li>@endif
                    </ol>
                </nav>
            @endif
            <div class="service-body">
                @if($record->body)<section class="prose detail-lead">@include('site.blog-text', ['copy' => $record->body])</section>@endif
                @include('site.sections')
                @if($record->meta['specs'] ?? [])
                    <section class="detail-chapter detail-table"><h2>{{ $site->text('specs') }}</h2>
                        <table>
                            <thead><tr><th scope="col">{{ $site->text('feature') }}</th><th scope="col">{{ $site->text('value') }}</th></tr></thead>
                            <tbody>@foreach($record->meta['specs'] as $line)<tr><th scope="row">{{ $line['name'] }}</th><td>{{ $line['value'] }}</td></tr>@endforeach</tbody>
                        </table>
                    </section>
                @endif
                @include('site.content-media')
                @include('site.faq-sources')
            </div>
        </div>
        @if($relatedContent->isNotEmpty())
            <section class="product-related"><h2>{{ $site->text('related') }}</h2>
                <div class="card-grid page-grid">@foreach($relatedContent as $item) @include('site.card') @endforeach</div>
            </section>
        @endif
        @if($relatedPosts->isNotEmpty())
            <section class="product-related"><h2>{{ $site->text('related_posts') }}</h2>
                <div class="blog-grid">@foreach($relatedPosts as $post) @include('site.blog-card') @endforeach</div>
            </section>
        @endif
        @if($commercial && $site->canLink('/teklif'))
            <section class="page-panel detail-cta">
                <div><h2>{{ $site->text('quote_title') }}</h2><p>{{ $site->text('quote_description') }}</p></div>
                <div class="product-actions">@include('site.detail-actions')</div>
            </section>
        @endif
    </div>
</article>
@endsection
