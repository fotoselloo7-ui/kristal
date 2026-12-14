@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a>
            @if($selected && ! $ownSelected)<span aria-hidden="true">/</span><a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a>@endif
        </nav>
        <h1>{{ $title }}</h1>
        @if($selected?->excerpt)<p class="prose">{{ $selected->excerpt }}</p>@endif
        </header>
        @if($sections->isNotEmpty())
            <nav class="category-list section-switch" aria-label="{{ $site->text('categories') }}">
                @foreach($sections as $section)
                    <a class="button button-outline" href="{{ $site->link($site->recordPath($section)) }}" @if($selected?->slug === $section->slug) aria-current="page" @endif>{{ $section->title }}</a>
                @endforeach
                <a class="button button-outline" href="{{ $site->link($collectionPath) }}" @unless($ownSelected) aria-current="page" @endunless>{{ $site->text('button_products') }}</a>
            </nav>
        @elseif($categories->isNotEmpty())
            <nav class="category-list" aria-label="{{ $site->text('categories') }}">
                <a class="button button-outline" href="{{ $site->link($collectionPath) }}" @unless($selected) aria-current="page" @endunless>{{ $site->text('all') }}</a>
                @foreach($categories as $category)
                    <a class="button button-outline" href="{{ $site->link($site->recordPath($category)) }}" @if($selected?->slug === $category->slug) aria-current="page" @endif>{{ $category->title }}</a>
                @endforeach
            </nav>
        @endif
        @if($items->isNotEmpty())
            <h2 class="visually-hidden">{{ $title }} · {{ $site->text('content_list') }}</h2>
            <div class="{{ $type === 'post' ? 'blog-grid' : 'card-grid page-grid' }}">
                @foreach($items as $item)
                    @if($type === 'post')
                        @include('site.blog-card', ['post' => $item])
                    @else
                        @include('site.card', ['priorityImage' => $loop->first])
                    @endif
                @endforeach
            </div>
        @else
            <div class="page-panel empty-collection">
                <p>{{ $site->text('empty') }}</p>
                @if($type === 'reference')
                    <div class="section-action"><a class="button button-outline" href="{{ $site->link('/uygulamalar') }}">{{ $site->text('collection_application') }} <x-site-icon name="arrow-right" /></a></div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
