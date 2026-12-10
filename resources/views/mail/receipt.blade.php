@extends('mail.layout')
@section('body')
<h1 style="margin:0 0 14px;font-size:19px;color:#081521;">Talebiniz alındı</h1>
<p style="margin:0 0 12px;font-size:14px;line-height:1.6;">Sayın {{ $inquiry->name }}, {{ $inquiry->kind === 'quote' ? 'teklif talebiniz' : 'mesajınız' }} kaydedildi. Talep numaranız <strong>{{ $inquiry->reference }}</strong>.</p>
<p style="margin:0;font-size:14px;line-height:1.6;">Bu ileti yalnızca talebinizin ulaştığını bildirir.@if($identity['phone'] ?? null) Sorularınız için {{ $identity['phone'] }} numarasını arayabilirsiniz.@endif</p>
<p style="margin:18px 0 0;font-size:14px;line-height:1.6;">Saygılarımızla,</p>
@endsection

