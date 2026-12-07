@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
            <nav class="breadcrumbs" aria-label="Sayfa konumu"><a href="{{ $site->link('/') }}">Anasayfa</a></nav>
            <h1>Site Haritası</h1>
        </header>
        <ul class="simple-list page-panel">
            @foreach(config('kristal.collections') as [$slug, $label])
                <li><a class="text-link" href="{{ $site->link('/'.$slug) }}">{{ $label }}</a></li>
            @endforeach
            <li><a class="text-link" href="{{ $site->link('/iletisim') }}">İletişim</a></li>
            <li><a class="text-link" href="{{ $site->link('/teklif') }}">Teklif Al</a></li>
        </ul>
    </div>
</div>
@endsection
