@extends('mail.layout')
@section('body')
<h1 style="margin:0 0 16px;font-size:19px;color:#081521;">{{ $inquiry->kind === 'quote' ? 'Yeni teklif talebi' : 'Yeni iletişim mesajı' }}</h1>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
@foreach($rows as $label => $value)
<tr>
<td style="padding:7px 10px 7px 0;border-bottom:1px solid #e1e9ee;color:#4b6678;vertical-align:top;width:38%;">{{ $label }}</td>
<td style="padding:7px 0;border-bottom:1px solid #e1e9ee;font-weight:600;word-break:break-word;">{{ $value }}</td>
</tr>
@endforeach
</table>
<h2 style="margin:20px 0 8px;font-size:15px;color:#081521;">Mesaj</h2>
<p style="margin:0;padding:12px 14px;background:#f3f7fa;border-left:3px solid #00cdeb;font-size:14px;line-height:1.6;word-break:break-word;">{!! nl2br(e($inquiry->message)) !!}</p>
<p style="margin:22px 0 0;"><a href="{{ $panelUrl }}" style="display:inline-block;background:#00cdeb;color:#031923;padding:11px 18px;border-radius:5px;font-weight:700;text-decoration:none;font-size:14px;">Yönetim panelinde aç</a></p>
@endsection
