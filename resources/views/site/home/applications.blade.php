@php($cards = $site->featured('reference')->concat($site->featured('application'))->take(4))
<section class="section applications" id="uygulamalar">
    <div class="container">
        @include('site.section-heading')
        @include('site.home.section-cover')
        <div class="card-grid">@foreach($cards as $item) @include('site.card') @endforeach</div>
        <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
    </div>
</section>
