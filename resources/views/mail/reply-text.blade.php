Sayın {!! $inquiry->name !!}, {!! $inquiry->reference !!} numaralı talebinizle ilgili yanıtımız:

{!! $body !!}

Gönderdiğiniz talep:
{!! $inquiry->message !!}

Bu e-postayı yanıtlayarak bize ulaşabilirsiniz.

Saygılarımızla,
@include('mail.signature-text', ['signature' => \App\Support\MailSignature::data()])
