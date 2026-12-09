@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}">
            <a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a>
            @if($selected)<span aria-hidden="true">/</span><a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a>@endif
        </nav>
        <h1>{{ $title }}</h1>
        @if($selected?->excerpt)<p class="prose">{{ $selected->excerpt }}</p>@endif
        </header>
        @if($categories->isNotEmpty())
            <nav class="category-list" aria-label="{{ $site->text('categories') }}">
                <a class="button button-outline" href="{{ $site->link($collectionPath) }}" @unless($selected) aria-current="page" @endunless>{{ $site->text('all') }}</a>
                @foreach($categories as $category)
                    <a class="button button-outline" href="{{ $site->link($site->recordPath($category)) }}" @if($selected?->slug === $category->slug) aria-current="page" @endif>{{ $category->title }}</a>
                @endforeach
            </nav>
        @endif
        @if($items->isNotEmpty())
            @if($items->contains(fn ($item) => $item->meta['illustrative'] ?? false))
                <p class="visual-note">{{ $site->text('sample_images') }}</p>
            @endif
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
