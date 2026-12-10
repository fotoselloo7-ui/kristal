@php
    $table = $record->meta['comparison'] ?? [];
    $blocks = array_values($record->meta['blocks'] ?? []);
    $tableAt = collect($blocks)->search(fn ($block) => $block['table'] ?? false);
    $tableAt = $tableAt === false ? count($blocks) - 1 : $tableAt;
@endphp
@foreach($blocks as $block)
    <section class="prose detail-chapter @if($panel ?? false) page-panel @endif" aria-labelledby="bolum-{{ $loop->iteration }}">
        <h2 id="bolum-{{ $loop->iteration }}">{{ $block['heading'] }}</h2>
        @include('site.blog-text', ['copy' => $block['text']])
        @php($hasTable = $loop->index === $tableAt && filled($table['header'] ?? null) && filled($table['rows'] ?? null))
        @php($tableInText = ($block['table'] ?? null) === 'text')
        @if($hasTable && $tableInText)@include('site.section-table')@endif
        @foreach($block['subsections'] ?? [] as $subsection)
            <h3>{{ $subsection['heading'] }}</h3>
            @include('site.blog-text', ['copy' => $subsection['text']])
        @endforeach
        @if($hasTable && ! $tableInText)@include('site.section-table')@endif
        @if($image = $site->libraryImage($block['media_id'] ?? null) ?? $site->media($block['illustration'] ?? null))
            <figure class="detail-image">
                <img src="{{ $image }}" width="1280" height="720" alt="{{ ($block['image_alt'] ?? null) ?: $site->libraryAlt($block['media_id'] ?? null) }}" loading="lazy" decoding="async">
                @if($record->meta['illustrative'] ?? false)<figcaption>{{ $site->text('sample_image') }}</figcaption>@endif
            </figure>
        @endif
    </section>
@endforeach
