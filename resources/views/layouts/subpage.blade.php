@extends('layouts.site')

@push('styles')
    <link rel="stylesheet" href="{{ $site->asset('site/subpages.css') }}">
@endpush

@section('content')
    @yield('page')
@endsection
