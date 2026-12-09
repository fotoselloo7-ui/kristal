@extends('layouts.subpage')
@section('page')
@php
    $blocks = array_values($record->meta['blocks'] ?? []);
    $faq = $record->meta['faq'] ?? [];
    $sources = collect($record->meta['sources'] ?? [])->filter(fn ($source) => str_starts_with($source['url'] ?? '', 'https://'));
    $table = $record->meta['comparison'] ?? [];
    $cover = $site->cover($record);
@endphp
<div class="page-content blog-detail">
    <div class="container">
        <article>
            <header class="page-heading">
                <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
                    <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a><span aria-hidden="true">/</span>
                    <a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a><span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $record->label() }}</span>
                </nav>
                @if($noindex)<p class="notice">{{ $site->text('preview') }}</p>@endif
                <h1>{{ $record->label() }}</h1>
                @include('site.blog-meta', ['post' => $record, 'showAuthor' => true])
            </header>
            @if($cover)
                <figure class="blog-image blog-cover">
                    <img src="{{ $cover }}" width="1280" height="720" alt="{{ $site->coverAlt($record) }}" fetchpriority="high" decoding="async">
                    @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('blog_illustration') }}</figcaption>@endif
                </figure>
            @endif
            <div class="blog-reading">
                <div class="prose blog-lead">@include('site.blog-text', ['copy' => $record->body ?: $record->excerpt])</div>
                @if($blocks !== [] || $faq)
                    <nav class="page-panel blog-toc" aria-labelledby="blog-toc-heading">
                        <p id="blog-toc-heading">{{ $site->text('blog_toc') }}</p>
                        <ol>
                            @foreach($blocks as $block)
                                @php($anchor = 'bolum-'.$loop->iteration)
                                <li><a href="#{{ $anchor }}">{{ $block['heading'] }}</a>
                                    @if($block['subsections'] ?? [])
                                        <ul>@foreach($block['subsections'] as $subsection)
                                            <li><a href="#{{ $anchor }}-{{ $loop->iteration }}">{{ $subsection['heading'] }}</a></li>
                                        @endforeach</ul>
                                    @endif
                                </li>
                            @endforeach
                            @if($faq)<li><a href="#sik-sorulanlar">{{ $site->text('faq') }}</a></li>@endif
                        </ol>
                    </nav>
                @endif
                <div class="blog-article-body">
                    @foreach($blocks as $block)
                        @php($anchor = 'bolum-'.$loop->iteration)
                        <section class="prose blog-chapter" aria-labelledby="{{ $anchor }}">
                            <h2 id="{{ $anchor }}">{{ $block['heading'] }}</h2>
                            @include('site.blog-text', ['copy' => $block['text']])
                            @if($loop->first && ($service = $relatedContent->firstWhere('type', 'service')))
                                <p><a class="text-link" href="{{ $site->link($site->recordPath($service)) }}">{{ $service->label() }}</a></p>
                            @endif
                            @foreach($block['subsections'] ?? [] as $subsection)
                                <h3 id="{{ $anchor }}-{{ $loop->iteration }}">{{ $subsection['heading'] }}</h3>
                                @include('site.blog-text', ['copy' => $subsection['text']])
                            @endforeach
                            @if($image = $site->libraryImage($block['media_id'] ?? null) ?? $site->media($block['illustration'] ?? null))
                                <figure class="blog-image">
                                    <img src="{{ $image }}" width="1280" height="720" alt="{{ ($block['image_alt'] ?? null) ?: $site->libraryAlt($block['media_id'] ?? null) }}" loading="lazy" decoding="async">
                                    @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('blog_illustration') }}</figcaption>@endif
                                </figure>
                            @endif
                            @if($loop->iteration === 3 && filled($table['header'] ?? null) && filled($table['rows'] ?? null))
                                <div class="blog-table">
                                    <table>
                                        <caption>{{ $site->text('blog_comparison') }}</caption>
                                        <thead><tr>@foreach($table['header'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
                                        <tbody>@foreach($table['rows'] as $row)
                                            <tr><th scope="row">{{ $row['item'] }}</th><td>{{ $row['method'] }}</td><td>{{ $row['check'] }}</td></tr>
                                        @endforeach</tbody>
                                    </table>
                                </div>
                            @endif
                        </section>
                    @endforeach
                    @include('site.content-media')
                    @if($faq)
                        <section class="prose blog-chapter">
                            <h2 id="sik-sorulanlar">{{ $site->text('faq') }}</h2>
                            @foreach($faq as $item)
                                <details><summary>{{ $item['question'] }}</summary><p>{{ $item['answer'] }}</p></details>
                            @endforeach
                        </section>
                    @endif
                    @if($sources->isNotEmpty())
                        <details class="prose blog-sources" open>
                            <summary>{{ $site->text('blog_sources') }}</summary>
                            <ul class="simple-list">
                                @foreach($sources as $source)
                                    <li><a class="text-link" href="{{ $source['url'] }}">{{ $source['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                    @unless($noindex)
                        @php($shareUrl = $site->preview ? 'https://fotoselloo7-ui.github.io/kristal'.$site->path.'/' : $schema['url'])
                        <nav class="blog-share" aria-label="{{ $site->text('blog_share') }}">
                            <span>{{ $site->text('blog_share') }}</span>
                            <a class="text-link" href="mailto:?subject={{ rawurlencode($record->label()) }}&amp;body={{ rawurlencode($shareUrl) }}">{{ $site->text('email') }}</a>
                            <a class="text-link" href="https://wa.me/?text={{ rawurlencode($record->label().' '.$shareUrl) }}" rel="noopener noreferrer">WhatsApp</a>
                        </nav>
                    @endunless
                </div>
            </div>
        </article>
        @if($relatedContent->isNotEmpty() || $relatedPosts->isNotEmpty())
            <section class="blog-related">
                <h2>{{ $site->text('related') }}</h2>
                @if($relatedContent->isNotEmpty())
                    <div class="card-grid page-grid" aria-label="{{ $site->text('blog_solutions') }}">
                        @foreach($relatedContent as $item) @include('site.card') @endforeach
                    </div>
                @endif
                @if($relatedPosts->isNotEmpty())
                    <div class="blog-grid" aria-label="{{ $site->text('collection_post') }}">
                        @foreach($relatedPosts as $post) @include('site.blog-card') @endforeach
                    </div>
                @endif
            </section>
        @endif
        @if($site->canLink('/teklif'))
            <section class="page-panel blog-quote">
                <div>
                    <h2>{{ $site->text('quote_title') }}</h2>
                    <p>{{ $site->text('quote_description') }}</p>
                </div>
                <a class="button button-primary" href="{{ $site->link('/teklif') }}">{{ $site->text('search_quote') }} <x-site-icon name="arrow-right" /></a>
            </section>
        @endif
    </div>
</div>
@endsection
