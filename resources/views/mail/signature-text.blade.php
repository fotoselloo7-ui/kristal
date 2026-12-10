@if($signature['enabled'])
--
{!! implode(PHP_EOL, array_filter([$signature['name'], $signature['title'], $signature['company'], $signature['company_line']])) !!}
@foreach($signature['contacts'] as $contact)
{!! $contact['label'] !!}: {!! $contact['text'] !!}
@endforeach
@if($signature['address'])
{!! $signature['address'] !!}
@endif
@endif
