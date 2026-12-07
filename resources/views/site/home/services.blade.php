<section class="section services" id="hizmetler">
    <div class="container">
        @include('site.section-heading')
        @include('site.home.section-cover')
        <div class="card-grid">
            @foreach($site->featured('service') as $item) @include('site.card') @endforeach
        </div>
        @if(($section->meta['show_section_button'] ?? false) && filled($section->meta['button'] ?? null))
            <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
        @endif
    </div>
</section>
