Talebiniz alındı

Sayın {!! $inquiry->name !!}, {!! $inquiry->noun() !!} kaydedildi.
Talep numaranız: {!! $inquiry->reference !!}

Bu ileti yalnızca talebinizin ulaştığını bildirir.@if($identity['phone'] ?? null) Telefon: {!! $identity['phone'] !!}@endif


Saygılarımızla,
@include('mail.signature-text', ['signature' => \App\Support\MailSignature::data()])
