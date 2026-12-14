@php($posts = $site->latestPosts()->take(min(12, max(1, (int) ($section->meta['post_limit'] ?? 3)))))
{{-- Another language shows the blog block only once it has articles of its own. --}}
@if($posts->isNotEmpty() || $site->locale === 'tr')
<section class="section blog-section" id="bilgi-merkezi">
    <div class="container">
        @include('site.section-heading')
        @if($posts->isNotEmpty())
            <div class="blog-grid">
                @foreach($posts as $post)
                    @include('site.blog-card', ['showExcerpt' => false])
                @endforeach
            </div>
        @else
            <p class="section-intro">{{ $site->text('empty') }}</p>
        @endif
        <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
    </div>
</section>
@endif
