@extends('layouts.subpage')
@section('page')
@php
    $cover = $site->cover($record);
    $pool = $site->catalogue($section?->slug);
    $otherProducts = $related->where('type', 'product')->filter(fn ($item) => $pool->contains('slug', $item->slug))
        ->concat($pool)->whereNotIn('slug', [$record->slug, $parent?->slug])->unique('slug')->take(3);
    $tabParent = $parent ?? $record;
    $tabs = $site->subProducts($tabParent);
    $shortBody = blank($record->excerpt) && filled($record->body) && mb_strlen($record->body) <= 350;
    $hasMedia = filled($record->meta['gallery'] ?? null) || filled($record->meta['pdf'] ?? null) || filled($record->meta['video'] ?? null);
@endphp
<article class="page-content product-detail">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a><span aria-hidden="true">/</span>
            <a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a><span aria-hidden="true">/</span>
            @if($parent)<a href="{{ $site->link($site->recordPath($parent)) }}">{{ $parent->label() }}</a><span aria-hidden="true">/</span>@endif
            <span aria-current="page">{{ $record->label() }}</span>
        </nav>
        @if($tabs->isNotEmpty())
            <nav class="sub-tabs" aria-label="{{ $tabParent->label() }}">
                <a href="{{ $site->link($site->recordPath($tabParent)) }}" @if($record->slug === $tabParent->slug) aria-current="page" @endif>{{ $tabParent->label() }}</a>
                @foreach($tabs as $tab)
                    <a href="{{ $site->link($site->recordPath($tab)) }}" @if($record->slug === $tab->slug) aria-current="page" @endif>{{ $tab->label() }}</a>
                @endforeach
            </nav>
        @endif
        @if($noindex)<p class="notice">{{ $site->text('preview') }}</p>@endif
        <div class="product-hero">
            @if($cover)
                <figure class="product-visual">
                    <img src="{{ $cover }}" width="1280" height="720" alt="{{ $site->coverAlt($record) }}" fetchpriority="high" decoding="async">
                </figure>
            @endif
            <div class="product-summary">
                <p class="product-kicker">{{ $collectionName }}</p>
                <header class="page-heading"><h1>{{ $record->label() }}</h1></header>
                @if($record->excerpt)<p class="prose">{{ $record->excerpt }}</p>@elseif($shortBody)<div class="prose">{!! nl2br(e($record->body)) !!}</div>@endif
                <div class="product-actions">
                    @include('site.detail-actions')
                    <a class="button button-outline" href="{{ $site->link($collectionPath) }}" aria-label="{{ $collectionName }}"><x-site-icon name="cpu" />{{ $section ? $section->title : $site->text('button_products') }}</a>
                </div>
            </div>
        </div>
        @if(($record->body && ! $shortBody) || !empty($record->meta['blocks']) || !empty($record->meta['specs']) || $hasMedia || !empty($record->meta['faq']) || $relatedContent->where('type', '!=', 'product')->isNotEmpty())
            <div class="product-body">
                @if($record->body && ! $shortBody)<section class="page-panel prose">@include('site.blog-text', ['copy' => $record->body])</section>@endif
                @include('site.sections', ['panel' => true])
                @if($record->meta['specs'] ?? [])
                    <section class="page-panel"><h2>{{ $site->text('specs') }}</h2>
                        <div class="product-spec-scroll"><table><thead><tr><th scope="col">{{ $site->text('feature') }}</th><th scope="col">{{ $site->text('value') }}</th></tr></thead>
                            <tbody>@foreach($record->meta['specs'] as $line)<tr><th scope="row">{{ $line['name'] }}</th><td>{{ $line['value'] }}</td></tr>@endforeach</tbody>
                        </table></div>
                    </section>
                @endif
                @if($hasMedia)<section class="page-panel">@include('site.content-media')</section>@endif
                @include('site.faq-sources', ['panel' => true])
                @if($relatedContent->where('type', '!=', 'product')->isNotEmpty())
                    <section class="page-panel"><h2>{{ $site->text('related') }}</h2><div class="card-grid page-grid">@foreach($relatedContent->where('type', '!=', 'product') as $item) @include('site.card') @endforeach</div></section>
                @endif
                @if($relatedPosts->isNotEmpty())
                    <section class="page-panel"><h2>{{ $site->text('related_posts') }}</h2><div class="blog-grid">@foreach($relatedPosts as $post) @include('site.blog-card') @endforeach</div></section>
                @endif
                @if($site->canLink('/teklif'))
                    <section class="page-panel detail-cta">
                        <div><h2>{{ $site->text('quote_title') }}</h2><p>{{ $site->text('quote_description') }}</p></div>
                        <div class="product-actions">@include('site.detail-actions')</div>
                    </section>
                @endif
            </div>
        @endif
        @if($otherProducts->isNotEmpty())
            <section class="product-related"><h2>{{ $collectionName }}</h2>
                <div class="card-grid page-grid">@foreach($otherProducts as $item) @include('site.card') @endforeach</div>
            </section>
        @endif
    </div>
</article>
@endsection
