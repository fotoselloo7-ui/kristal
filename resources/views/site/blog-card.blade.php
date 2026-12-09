@php($postUrl = $site->link($site->recordPath($post)))
<article class="blog-card">
    <div class="blog-card-cover">
        @if($image = $site->cover($post))
            <img src="{{ $image }}" alt="{{ $site->coverAlt($post) }}" width="1280" height="720" loading="lazy" decoding="async">
        @endif
    </div>
    <div class="blog-card-content">
        @include('site.blog-meta')
        <h3><a href="{{ $postUrl }}">{{ $post->label() }}</a></h3>
        @if($post->excerpt)<p class="blog-card-excerpt">{{ $post->excerpt }}</p>@endif
        <a class="blog-card-more" href="{{ $postUrl }}" aria-label="{{ $site->text('blog_more') }} · {{ $post->label() }}">
            {{ $site->text('blog_more') }} <x-site-icon name="arrow-right" />
        </a>
    </div>
</article>
