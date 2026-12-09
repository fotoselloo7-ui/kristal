@foreach(preg_split('/\R\h*\R/u', trim((string) $copy), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
    <p>{{ $paragraph }}</p>
@endforeach
