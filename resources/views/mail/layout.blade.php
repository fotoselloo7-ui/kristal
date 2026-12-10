@php($signature = \App\Support\MailSignature::data())
<!doctype html>
<html lang="tr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kristal Group</title>
<style>@@media (max-width:480px){.kg-col{display:block!important;width:100%!important;box-sizing:border-box!important}.kg-photo{width:100%!important;height:auto!important}}</style></head>
<body style="margin:0;padding:0;background:#eef3f6;font-family:Poppins,'Segoe UI',Arial,sans-serif;color:#102737;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef3f6;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #d5e0e7;">
<tr><td align="center" style="background:#01070e;padding:10px 24px;border-bottom:3px solid #00cdeb;">
<img src="{{ $message->embed(public_path('site/images/logo-email.png')) }}" width="260" alt="Kristal Group" style="display:block;width:260px;max-width:100%;height:auto;border:0;">
</td></tr>
<tr><td align="left" style="padding:24px;">@yield('body')</td></tr>
@if($signature['enabled'])
<tr><td align="left" style="padding:0;">
@include('mail.signature', [
    'logoSrc' => null,
    'bannerSrc' => $signature['show_banner']
        ? $message->embed($signature['banner_image'] ? storage_path('app/public/'.$signature['banner_image']) : public_path('site/images/mail-banner.jpg'))
        : null,
])
</td></tr>
@endif
<tr><td align="left" style="background:#f3f7fa;padding:12px 24px;font-size:11px;color:#4b6678;">Bu ileti kristalgroups.com üzerinden gönderildi.</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
