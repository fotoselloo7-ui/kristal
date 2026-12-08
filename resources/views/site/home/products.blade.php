@php($products = $site->featured('product'))
<section class="section products" id="urunler">
    <div class="container">
        @include('site.section-heading')
        @include('site.home.section-cover')
        <div class="products-slider" data-products>
            <button class="carousel-arrow carousel-previous" type="button" aria-label="{{ $site->text('previous_product') }}" data-product-direction="-1" hidden><x-site-icon name="chevron-left" /></button>
            <div class="product-track" data-product-track>
                @foreach($products as $item) @include('site.card') @endforeach
            </div>
            <button class="carousel-arrow carousel-next" type="button" aria-label="{{ $site->text('next_product') }}" data-product-direction="1" hidden><x-site-icon name="chevron-right" /></button>
        </div>
        <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
    </div>
</section>
