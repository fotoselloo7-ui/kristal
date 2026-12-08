@extends('layouts.subpage')
@section('page')
<article class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a><span aria-hidden="true">/</span>
            <a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a>
        </nav>
        @if($noindex)<p class="notice">{{ $site->text('preview') }}</p>@endif
        <h1>{{ $record->label() }}</h1>
        @if($record->excerpt)<p class="prose">{{ $record->excerpt }}</p>@endif
        </header>
        @if($cover = $site->cover($record))
            <figure class="page-cover">
                <img src="{{ $cover }}" width="1280" height="720" alt="{{ $site->coverAlt($record) }}" fetchpriority="high">
                @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('sample_image') }}</figcaption>@endif
            </figure>
        @endif
        @if($record->body)<div class="prose">{!! nl2br(e($record->body)) !!}</div>@endif
        @foreach($record->meta['blocks'] ?? [] as $block)
            <section class="prose"><h2>{{ $block['heading'] }}</h2><p>{!! nl2br(e($block['text'])) !!}</p></section>
        @endforeach
        @if($record->meta['specs'] ?? [])
            <h2>{{ $site->text('specs') }}</h2>
            <table>
                <thead><tr><th scope="col">{{ $site->text('feature') }}</th><th scope="col">{{ $site->text('value') }}</th></tr></thead>
                <tbody>@foreach($record->meta['specs'] as $line)<tr><th scope="row">{{ $line['name'] }}</th><td>{{ $line['value'] }}</td></tr>@endforeach</tbody>
            </table>
        @endif
        @if($record->meta['gallery'] ?? [])
            <h2>{{ $site->text('gallery') }}</h2>
            <div class="media-gallery">
                @foreach($record->meta['gallery'] as $image)
                    @if($url = $site->libraryImage($image['media_id'] ?? null) ?? $site->media($image['file'] ?? null))
                        <img src="{{ $url }}" width="512" height="304" loading="lazy" decoding="async" alt="{{ $image['alt'] ?? $site->libraryAlt($image['media_id'] ?? null) ?? '' }}">
                    @endif
                @endforeach
            </div>
        @endif
        @if($url = $site->media($record->meta['pdf'] ?? null))
            <h2>{{ $site->text('document') }}</h2>
            <p><a class="text-link" href="{{ $url }}">{{ $site->text('open_pdf') }}</a></p>
        @endif
        @if(($video = $record->meta['video'] ?? null) && str_starts_with($video, 'https://'))
            <h2>{{ $site->text('video') }}</h2>
            <p><a class="text-link" href="{{ $video }}" rel="noopener noreferrer">{{ $site->text('watch') }}</a></p>
        @endif
        @if($record->meta['faq'] ?? [])
            <h2>{{ $site->text('faq') }}</h2>
            @foreach($record->meta['faq'] as $item)
                <details class="prose"><summary>{{ $item['question'] }}</summary><p>{{ $item['answer'] }}</p></details>
            @endforeach
        @endif
        @if($related->isNotEmpty())
            <h2>{{ $site->text('related') }}</h2>
            <ul class="simple-list">@foreach($related as $item)<li><a class="text-link" href="{{ $site->link($site->recordPath($item)) }}">{{ $item->label() }}</a></li>@endforeach</ul>
        @endif
        @if(in_array($record->type, ['service', 'product', 'application'], true) && $site->canLink('/teklif'))
            <div class="category-list"><a class="button button-primary" href="{{ $site->link('/teklif') }}">{{ $site->text('search_quote') }} <x-site-icon name="arrow-right" /></a></div>
        @endif
    </div>
</article>
@endsection
