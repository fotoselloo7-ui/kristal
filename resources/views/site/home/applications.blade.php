@php($cards = $site->featured('reference')->concat($site->featured('application'))->take(4))
<section class="section applications" id="uygulamalar">
    <div class="container">
        @include('site.section-heading')
        @include('site.home.section-cover')
        @if($cards->contains(fn ($card) => $card->meta['illustrative'] ?? false))
            <p class="visual-note">{{ $site->text('sample_applications') }}</p>
        @endif
        <div class="card-grid">@foreach($cards as $item) @include('site.card') @endforeach</div>
        <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
    </div>
</section>
