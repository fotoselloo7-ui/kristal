@extends('layouts.site')

@section('content')
@php
    $sections = $site->records('section')->whereIn('slug', config('kristal.sections'));
    $slides = $site->records('slide');
@endphp
@if(! $sections->contains('slug', 'hero') || $slides->isEmpty())
    <h1 class="visually-hidden">{{ $site->setting('title', 'Kristal Group') }}</h1>
@endif
@foreach($sections as $section)
    @includeIf('site.home.'.$section->slug)
@endforeach
@endsection
