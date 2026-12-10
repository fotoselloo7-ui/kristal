@extends('layouts.subpage')
@section('page')
@php
    $cover = $site->cover($record);
    $otherProducts = $related->where('type', 'product')->concat($site->records('product'))
        ->where('slug', '!=', $record->slug)->unique('slug')->take(3);
    $shortBody = blank($record->excerpt) && filled($record->body) && mb_strlen($record->body) <= 350;
    $hasMedia = filled($record->meta['gallery'] ?? null) || filled($record->meta['pdf'] ?? null) || filled($record->meta['video'] ?? null);
@endphp
<article class="page-content product-detail">
    <div class="container">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a><span aria-hidden="true">/</span>
            <a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $record->label() }}</span>
        </nav>
        @if($noindex)<p class="notice">{{ $site->text('preview') }}</p>@endif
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
                @if($record->excerpt)<p class="prose">{{ $record->excerpt }}</p>@elseif($shortBody)<div class="prose">{!! nl2br(e($record->body)) !!}</div>@endif
                <div class="product-actions">
                    @if($site->canLink('/teklif'))<a class="button button-primary" href="{{ $site->link('/teklif') }}">{{ $site->text('search_quote') }} <x-site-icon name="arrow-right" /></a>@endif
                    <a class="button button-outline" href="{{ $site->link($collectionPath) }}">{{ $collectionName }} <x-site-icon name="arrow-right" /></a>
                </div>
            </div>
        </div>
        @if(($record->body && ! $shortBody) || !empty($record->meta['blocks']) || !empty($record->meta['specs']) || $hasMedia || !empty($record->meta['faq']) || $related->where('type', '!=', 'product')->isNotEmpty())
            <div class="product-body">
                @if(($record->body && ! $shortBody) || !empty($record->meta['blocks']))
                    <section class="page-panel">
                        @if($record->body && ! $shortBody)<div class="prose">{!! nl2br(e($record->body)) !!}</div>@endif
                        @foreach($record->meta['blocks'] ?? [] as $block)<section class="prose"><h2>{{ $block['heading'] }}</h2><p>{!! nl2br(e($block['text'])) !!}</p></section>@endforeach
                    </section>
                @endif
                @if($record->meta['specs'] ?? [])
                    <section class="page-panel"><h2>{{ $site->text('specs') }}</h2>
                        <div class="product-spec-scroll"><table><thead><tr><th scope="col">{{ $site->text('feature') }}</th><th scope="col">{{ $site->text('value') }}</th></tr></thead>
                            <tbody>@foreach($record->meta['specs'] as $line)<tr><th scope="row">{{ $line['name'] }}</th><td>{{ $line['value'] }}</td></tr>@endforeach</tbody>
                        </table></div>
                    </section>
                @endif
                @if($hasMedia)<section class="page-panel">@include('site.content-media')</section>@endif
                @if($record->meta['faq'] ?? [])
                    <section class="page-panel"><h2>{{ $site->text('faq') }}</h2>@foreach($record->meta['faq'] as $item)<details class="prose"><summary>{{ $item['question'] }}</summary><p>{{ $item['answer'] }}</p></details>@endforeach</section>
                @endif
                @if($related->where('type', '!=', 'product')->isNotEmpty())
                    <section class="page-panel"><h2>{{ $site->text('related') }}</h2><div class="card-grid page-grid">@foreach($related->where('type', '!=', 'product') as $item) @include('site.card') @endforeach</div></section>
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
