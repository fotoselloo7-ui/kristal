<ul class="review-grid">
    @foreach($reviews as $review)
        <li class="review-card">
            <div class="review-author">
                @if($photo = $site->media($review['photo']))
                    <img src="{{ $photo }}" width="44" height="44" alt="" loading="lazy">
                @else
                    <i class="review-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($review['author'], 0, 1)) }}</i>
                @endif
                <div>
                    <span>{{ $review['author'] }}</span>
                    @if($review['role'])<small>{{ $review['role'] }}</small>@endif
                </div>
            </div>
            @if($review['rating'])
                <p class="review-stars" role="img" aria-label="{{ $site->text('reviews_stars', [':rating' => $review['rating']]) }}">{{ str_repeat('★', $review['rating']) }}<span>{{ str_repeat('★', 5 - $review['rating']) }}</span></p>
            @endif
            @if(mb_strlen($review['text']) > 220)
                <details class="review-text"><summary><span>{{ $review['text'] }}</span><em>{{ $site->text('reviews_more') }}</em></summary><p>{{ $review['text'] }}</p></details>
            @else
                <p class="review-text">{{ $review['text'] }}</p>
            @endif
        </li>
    @endforeach
</ul>
