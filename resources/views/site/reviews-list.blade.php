<div class="reviews-summary">
    @if($data['rating'] !== null)
        <strong>{{ number_format($data['rating'], 1, ',', '') }}</strong>
        <span class="review-stars" aria-hidden="true">{{ str_repeat('★', (int) round($data['rating'])) }}{{ str_repeat('☆', 5 - (int) round($data['rating'])) }}</span>
        <span>{{ $site->text('reviews_rating') }}@if($data['count'] !== null) · {{ $site->text('reviews_count', [':count' => number_format($data['count'], 0, ',', '.')]) }}@endif</span>
    @endif
    <span class="google-attribution" translate="no">Google Maps</span>
</div>
<ul class="review-grid">
    @foreach($data['reviews'] as $review)
        <li class="review-card">
            <div class="review-author">
                @if($review['photo'])<img src="{{ $review['photo'] }}" width="44" height="44" alt="" loading="lazy" referrerpolicy="no-referrer">@endif
                <div>
                    @if($review['author_url'])
                        <a href="{{ $review['author_url'] }}" target="_blank" rel="noopener noreferrer">{{ $review['author'] }}</a>
                    @else
                        <span>{{ $review['author'] }}</span>
                    @endif
                    <small>{{ $review['date'] }}</small>
                </div>
            </div>
            <p class="review-stars" role="img" aria-label="{{ $site->text('reviews_stars', [':rating' => $review['rating']]) }}">{{ str_repeat('★', $review['rating']) }}<span>{{ str_repeat('★', 5 - $review['rating']) }}</span></p>
            @if($review['text'])
                @if(mb_strlen($review['text']) > 220)
                    <details class="review-text"><summary><span>{{ $review['text'] }}</span><em>{{ $site->text('reviews_more') }}</em></summary><p>{{ $review['text'] }}</p></details>
                @else
                    <p class="review-text">{{ $review['text'] }}</p>
                @endif
            @endif
            @if($review['original'])
                <details class="review-original"><summary>{{ $site->text('reviews_translated') }} · {{ $site->text('reviews_original') }}</summary><p>{{ $review['original'] }}</p></details>
            @endif
            <div class="review-source">
                <span class="google-attribution" translate="no">Google Maps</span>
                @if($review['url'])<a class="text-link" href="{{ $review['url'] }}" target="_blank" rel="noopener noreferrer">{{ $site->text('reviews_view') }}</a>@endif
            </div>
        </li>
    @endforeach
</ul>
<p class="reviews-note">
    {{ $site->text('reviews_order_'.$data['sort']) }}
    @if(count($data['ratings']) < 5){{ $site->text('reviews_filtered', [':stars' => implode(', ', $data['ratings'])]) }}@endif
    {{ $site->text('reviews_unverified') }}
</p>
