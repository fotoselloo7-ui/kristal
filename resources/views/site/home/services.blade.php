<section class="section services" id="hizmetler">
    <div class="container">
        @include('site.section-heading')
        <div class="card-grid">
            @foreach($site->featured('service') as $item) @include('site.card') @endforeach
        </div>
    </div>
</section>
