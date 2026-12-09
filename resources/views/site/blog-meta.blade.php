<p class="blog-meta">
    @if($post->meta['blog_category'] ?? null)<span>{{ $post->meta['blog_category'] }}</span>@endif
    @if($date = $post->publicationDate())
        <time datetime="{{ $date->toIso8601String() }}">{{ $date->copy()->setTimezone('Europe/Istanbul')->locale($site->locale)->isoFormat('LL') }}</time>
    @endif
    @if($showAuthor ?? false)
        <span>{{ filled($post->meta['author'] ?? null)
            ? $site->text('blog_author', [':author' => $post->meta['author']])
            : $site->setting('title', 'Kristal Group') }}</span>
        <span>{{ $site->text('blog_read_time', [':minutes' => max(1, (int) ceil($post->editorialWordCount() / 200))]) }}</span>
        @if($modified = $post->updated_at ?? $post->publicationDate())
            <span>{{ $site->text('blog_updated') }} <time datetime="{{ $modified->toIso8601String() }}">{{ $modified->copy()->setTimezone('Europe/Istanbul')->locale($site->locale)->isoFormat('LL') }}</time></span>
        @endif
    @endif
</p>
