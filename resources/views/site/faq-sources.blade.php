@if($record->meta['faq'] ?? [])
    <section class="prose detail-chapter detail-faq @if($panel ?? false) page-panel @endif">
        <h2 id="sik-sorulanlar">{{ $site->text('faq') }}</h2>
        @foreach($record->meta['faq'] as $item)
            <details><summary>{{ $item['question'] }}</summary><p>{{ $item['answer'] }}</p></details>
        @endforeach
    </section>
@endif
@php($sources = collect($record->meta['sources'] ?? [])->filter(fn ($source) => str_starts_with($source['url'] ?? '', 'https://')))
@if($sources->isNotEmpty())
    <section class="detail-chapter detail-sources @if($panel ?? false) page-panel @endif">
        <h2>{{ $site->text('blog_sources') }}</h2>
        <ul class="simple-list">
            @foreach($sources as $source)<li><a class="text-link" href="{{ $source['url'] }}" rel="noopener noreferrer">{{ $source['label'] }}</a></li>@endforeach
        </ul>
    </section>
@endif
