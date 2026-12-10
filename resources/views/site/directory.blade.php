@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
            <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}"><a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a></nav>
            <h1>{{ $site->text('search_map') }}</h1>
        </header>
        <ul class="simple-list page-panel">
            @foreach(config('kristal.collections') as $kind => [$slug, $label])
                @continue(! $site->canLink('/'.$slug))
                <li><a class="text-link" href="{{ $site->link('/'.$slug) }}">{{ $site->text('collection_'.$kind) }}</a></li>
            @endforeach
            @if($site->canLink('/iletisim'))
            <li><a class="text-link" href="{{ $site->link('/iletisim') }}">{{ $site->text('search_contact') }}</a></li>
            <li><a class="text-link" href="{{ $site->link('/teklif') }}">{{ $site->text('search_quote') }}</a></li>
            @endif
            @if($site->locale === 'tr')<li><a class="text-link" href="{{ $site->link('/destek') }}">Teknik Destek</a></li>@endif
        </ul>
    </div>
</div>
@endsection
