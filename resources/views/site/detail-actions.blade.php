@if($site->canLink('/teklif'))
    <a class="button button-primary" href="{{ $site->link('/teklif') }}@unless($site->preview)@if($record->type === 'service')?hizmet={{ $record->slug }}@elseif($record->type === 'product')?urun={{ $record->slug }}@endif @endunless">{{ $site->text('search_quote') }} <x-site-icon name="arrow-right" /></a>
@endif
@if($chat = $site->whatsappUrl($record))
    <a class="button button-whatsapp" href="{{ $chat }}" target="_blank" rel="noopener noreferrer"><x-site-icon name="whatsapp" />{{ $site->text('whatsapp_info') }}</a>
@endif
