@php
    if (! isset($site)) {
        try {
            $site = new \App\Support\Site(path: '/404');
        } catch (\Illuminate\Database\QueryException) {
            $site = new \App\Support\Site(path: '/404', offline: true);
        }
    }
    $title = 'Sayfa bulunamadı';
    $noindex = true;
@endphp
@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
            <p class="kicker">404</p>
            <h1>Sayfa bulunamadı</h1>
        </header>
        <div class="page-panel empty-collection">
            <p>Aradığınız sayfa taşınmış veya kaldırılmış olabilir.</p>
            <a class="button button-primary" href="{{ $site->link('/') }}">Ana Sayfa <x-site-icon name="arrow-right" /></a>
        </div>
    </div>
</div>
@endsection
