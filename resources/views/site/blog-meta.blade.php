<p class="blog-meta">
    @if($post->meta['blog_category'] ?? null)<span>{{ $post->meta['blog_category'] }}</span>@endif
    @if($date = $post->publicationDate())
        <time datetime="{{ $date->toIso8601String() }}">{{ $date->copy()->setTimezone('Europe/Istanbul')->locale($site->locale)->isoFormat('LL') }}</time>
    @endif
    @if(($showAuthor ?? false) && ($post->meta['author'] ?? null))
        <span>{{ $site->text('blog_author', [':author' => $post->meta['author']]) }}</span>
    @endif
</p>
