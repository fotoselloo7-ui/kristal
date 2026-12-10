@php($postUrl = $site->link($site->recordPath($post)))
<article class="blog-card">
    <div class="blog-card-cover">
        @if($image = $site->cover($post))
            <img src="{{ $image }}" @if($thumb = $site->blogThumbnail($post))
                srcset="{{ $thumb }} 640w, {{ $image }} 1280w" sizes="(max-width: 350px) 90vw, (max-width: 1023px) 46vw, 430px"
            @endif alt="{{ $site->coverAlt($post) }}" width="1280" height="720" loading="lazy" decoding="async">
        @endif
    </div>
    <div class="blog-card-content">
        @include('site.blog-meta')
        <h3><a href="{{ $postUrl }}">{{ $post->label() }}</a></h3>
        @if(($showExcerpt ?? true) && $post->excerpt)<p class="blog-card-excerpt">{{ $post->excerpt }}</p>@endif
        <a class="blog-card-more" href="{{ $postUrl }}" aria-label="{{ $site->text('blog_more') }} · {{ $post->label() }}">
            {{ $site->text('blog_more') }} <x-site-icon name="arrow-right" />
        </a>
    </div>
</article>
