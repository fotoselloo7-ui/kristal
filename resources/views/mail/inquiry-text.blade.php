{{ $inquiry->kind === 'quote' ? 'YENİ TEKLİF TALEBİ' : 'YENİ İLETİŞİM MESAJI' }}

@foreach($rows as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach

Mesaj:
{!! $inquiry->message !!}

Yönetim panelinde aç: {!! $panelUrl !!}


@include('mail.signature-text', ['signature' => \App\Support\MailSignature::data()])
