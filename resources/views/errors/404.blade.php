@php
    if (! isset($site)) {
        try {
            $site = new \App\Support\Site(path: '/404');
        } catch (\Illuminate\Database\QueryException) {
            $site = new \App\Support\Site(path: '/404', offline: true);
        }
    }
    $title = $site->text('not_found');
    $noindex = true;
@endphp
@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
            <p class="kicker">404</p>
            <h1>{{ $title }}</h1>
        </header>
        <div class="page-panel empty-collection">
            <p>{{ $site->text('not_found_body') }}</p>
            @if($site->canLink('/') || $site->canLink('/site-haritasi'))
            <a class="button button-primary" href="{{ $site->link('/') }}">{{ $site->text('search_home') }} <x-site-icon name="arrow-right" /></a>
            @endif
        </div>
    </div>
</div>
@endsection
