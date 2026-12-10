@if($signature['enabled'])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;background:#ffffff;font-family:Poppins,'Segoe UI',Arial,sans-serif;">
<tr><td style="padding:18px 24px 20px;border-top:1px solid #e1e9ee;">
<table role="presentation" cellpadding="0" cellspacing="0" style="border-collapse:collapse;"><tr>
@if($logoSrc)
<td class="kg-col" style="vertical-align:middle;padding:0 16px 8px 0;"><img src="{{ $logoSrc }}" width="190" height="47" alt="Kristal Group" style="display:block;width:190px;height:47px;border:0;border-radius:6px;"></td>
@endif
<td class="kg-col" style="vertical-align:middle;border-left:3px solid #00cdeb;padding:2px 0 2px 14px;">
@if($signature['name'])<div style="font-size:16px;line-height:22px;font-weight:700;color:#081521;">{{ $signature['name'] }}</div>@endif
@if($signature['title'])<div style="font-size:12px;line-height:18px;color:#4b6678;">{{ $signature['title'] }}</div>@endif
@if($signature['company'])<div style="font-size:14px;line-height:20px;font-weight:700;color:#081521;">{{ $signature['company'] }}</div>@endif
@if($signature['company_line'])<div style="font-size:12px;line-height:18px;color:#4b6678;padding-bottom:4px;">{{ $signature['company_line'] }}</div>@endif
@foreach($signature['contacts'] as $contact)
<div style="font-size:13px;line-height:20px;"><span style="display:inline-block;min-width:68px;font-weight:700;color:#007a8c;">{{ $contact['label'] }}</span> <a href="{{ $contact['href'] }}" style="color:#102737;text-decoration:none;">{{ $contact['text'] }}</a></div>
@endforeach
@if($signature['address'])<div style="font-size:12px;line-height:18px;color:#4b6678;padding-top:4px;">{{ $signature['address'] }}</div>@endif
</td>
</tr></table>
</td></tr>
</table>
@if($signature['show_banner'])
@if($signature['banner_image'])
<a href="{{ $signature['banner_url'] }}" style="display:block;text-decoration:none;"><img src="{{ $bannerSrc }}" width="600" alt="{{ trim($signature['banner_lead'].' '.$signature['banner_accent']) }}" style="display:block;width:100%;max-width:600px;height:auto;border:0;"></a>
@else
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#021528" style="border-collapse:collapse;background:#021528;font-family:Poppins,'Segoe UI',Arial,sans-serif;">
<tr>
<td class="kg-col" width="330" style="vertical-align:middle;padding:18px 22px;">
<div style="font-size:21px;line-height:26px;font-weight:700;color:#ffffff;">{{ $signature['banner_lead'] }}</div>
@if($signature['banner_accent'])<div style="font-size:21px;line-height:26px;font-weight:700;color:#00cdeb;">{{ $signature['banner_accent'] }}</div>@endif
@if($signature['banner_text'])<div style="font-size:11px;line-height:17px;color:#b9d2e2;padding-top:6px;">{{ $signature['banner_text'] }}</div>@endif
@if($signature['banner_button'])<div style="padding-top:12px;"><a href="{{ $signature['banner_url'] }}" style="display:inline-block;background:#00cdeb;color:#031923;padding:8px 16px;border-radius:5px;font-size:13px;line-height:18px;font-weight:700;text-decoration:none;white-space:nowrap;">{{ $signature['banner_button'] }} &rarr;</a></div>@endif
</td>
<td class="kg-col" width="270" style="vertical-align:middle;padding:0;font-size:0;line-height:0;">
<a href="{{ $signature['banner_url'] }}"><img class="kg-photo" src="{{ $bannerSrc }}" width="270" height="170" alt="" style="display:block;width:270px;height:170px;border:0;"></a>
</td>
</tr>
</table>
@endif
@endif
@endif
