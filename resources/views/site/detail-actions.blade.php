@if($site->canLink('/teklif'))
    <a class="button button-primary" href="{{ $site->link('/teklif') }}@unless($site->preview)@if($record->type === 'service')?hizmet={{ $record->slug }}@elseif($record->type === 'product')?urun={{ $record->slug }}@endif @endunless"><x-site-icon name="file-text" />{{ $site->text('search_quote') }}</a>
@endif
@if($chat = $site->whatsappUrl($record))
    <a class="button button-whatsapp" href="{{ $chat }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $site->text('whatsapp_info') }}"><x-site-icon name="whatsapp" />WhatsApp</a>
@endif
