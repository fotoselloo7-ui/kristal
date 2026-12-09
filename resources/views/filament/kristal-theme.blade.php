<link rel="stylesheet" href="{{ asset('css/kristal/admin.css') }}?v={{ filemtime(public_path('css/kristal/admin.css')) }}">
@if($colors = $appearance->siteCss())
    <style>:root { {{ $colors }} }</style>
@endif
