@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="Sayfa konumu">
            <a href="{{ $site->link('/') }}">Anasayfa</a>
            @if($selected)<span aria-hidden="true">/</span><a href="{{ $site->link($collectionPath) }}">{{ $collectionName }}</a>@endif
        </nav>
        <h1>{{ $title }}</h1>
        @if($selected?->excerpt)<p class="prose">{{ $selected->excerpt }}</p>@endif
        </header>
        @if($categories->isNotEmpty())
            <nav class="category-list" aria-label="Kategoriler">
                <a class="button button-outline" href="{{ $site->link($collectionPath) }}" @unless($selected) aria-current="page" @endunless>Tümü</a>
                @foreach($categories as $category)
                    <a class="button button-outline" href="{{ $site->link($site->recordPath($category)) }}" @if($selected?->slug === $category->slug) aria-current="page" @endif>{{ $category->title }}</a>
                @endforeach
            </nav>
        @endif
        @if($items->isNotEmpty())
            @if($items->contains(fn ($item) => $item->meta['illustrative'] ?? false))
                <p class="visual-note">Temsili görseller</p>
            @endif
            <div class="card-grid page-grid">@foreach($items as $item) @include('site.card') @endforeach</div>
        @else
            <div class="page-panel empty-collection">
                <p>Bu bölümde henüz yayımlanmış içerik bulunmuyor.</p>
                @if($type === 'reference')
                    <a class="button button-outline" href="{{ $site->link('/uygulamalar') }}">Uygulama Alanları <x-site-icon name="arrow-right" /></a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
