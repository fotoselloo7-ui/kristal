@php($chat = $site->whatsappUrl(isset($record) && $record instanceof \App\Models\Content ? $record : null))
@if($chat)
    <a class="whatsapp-float" href="{{ $chat }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $site->text('whatsapp_label') }}">
        <x-site-icon name="whatsapp" /><span>{{ $site->text('whatsapp_label') }}</span>
    </a>
@endif
