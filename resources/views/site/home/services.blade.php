<section class="section services" id="hizmetler">
    <div class="container">
        @include('site.section-heading')
        @include('site.home.section-cover')
        <div class="card-grid">
            @foreach($site->featured('service') as $item) @include('site.card') @endforeach
        </div>
        @if(($section->meta['show_section_button'] ?? true) && filled($section->meta['button'] ?? null))
            <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
        @endif
    </div>
</section>
{{-- Decorative strip: the same service names are already linked in the cards above. --}}
@if(($names = $site->featured('service'))->count() > 1)
<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        @foreach([1, 2] as $copy)
            <div class="marquee-group">@foreach($names as $name)<span>{{ $name->label() }}</span>@endforeach</div>
        @endforeach
    </div>
</div>
@endif
