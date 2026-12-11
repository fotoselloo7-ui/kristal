@extends('layouts.site')

@section('body_class', 'home-page')

@push('styles')
    <link rel="stylesheet" href="{{ $site->asset('site/subpages.css') }}">
@endpush

@section('content')
@php
    $sections = $site->records('section')->whereIn('slug', config('kristal.sections'));
    $slides = $site->records('slide');
    if (filled($previewSlide ?? null)) {
        $slides = $slides->sortBy(fn ($slide) => $slide->slug === $previewSlide ? 0 : 1)->values();
    }
@endphp
@if(! $sections->contains('slug', 'hero') || $slides->isEmpty())
    <h1 class="visually-hidden">{{ $site->setting('title', 'Kristal Group') }}</h1>
@endif
@foreach($sections as $section)
    @includeIf('site.home.'.$section->slug)
@endforeach
@endsection
