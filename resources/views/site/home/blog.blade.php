@php($posts = $site->latestPosts()->take(min(12, max(1, (int) ($section->meta['post_limit'] ?? 3)))))
@if($posts->isNotEmpty())
    <section class="section blog-section" id="bilgi-merkezi">
        <div class="container">
            @include('site.section-heading')
            <div class="blog-grid">
                @foreach($posts as $post)
                    @include('site.blog-card')
                @endforeach
            </div>
            <div class="section-action">@include('site.action', ['style' => 'button-outline button-small'])</div>
        </div>
    </section>
@endif
