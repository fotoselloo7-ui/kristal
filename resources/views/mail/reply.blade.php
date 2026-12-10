@extends('mail.layout')
@section('body')
<h1 style="margin:0 0 14px;font-size:19px;color:#081521;">Talebinize yanıt</h1>
<p style="margin:0 0 14px;font-size:14px;line-height:1.6;">Sayın {{ $inquiry->name }}, <strong>{{ $inquiry->reference }}</strong> numaralı talebinizle ilgili yanıtımız:</p>
<p style="margin:0;padding:12px 14px;background:#f3f7fa;border-left:3px solid #00cdeb;font-size:14px;line-height:1.6;word-break:break-word;">{!! nl2br(e($body)) !!}</p>
<p style="margin:18px 0 6px;font-size:12px;color:#4b6678;">Gönderdiğiniz talep</p>
<p style="margin:0;font-size:12px;line-height:1.6;color:#4b6678;word-break:break-word;">{!! nl2br(e($inquiry->message)) !!}</p>
<p style="margin:18px 0 0;font-size:14px;line-height:1.6;">Bu e-postayı yanıtlayarak bize ulaşabilirsiniz.</p>
<p style="margin:12px 0 0;font-size:14px;line-height:1.6;">Saygılarımızla,</p>
@endsection
