# E-posta (SMTP) durumu · 10 Aralık 2026

## Sonuç: gönderim canlı sitede çalışıyor

- `info@kristalgroups.com` kutusu TürkTicaret kurumsal e-posta paketinde açıldı; parolayı hesap sahibi belirledi. Webmail: https://webmail.turkticaret.net/
- Panel → **SMTP Ayarları**: `smtp.turkticaret.net`, 465, TLS ([TürkTicaret yönergesi](https://support-center.turkticaret.net/outlook-mail-kurulumu-nasil-yapabilirim/)). Parolayı hesap sahibi girdi.
- Hosting sunucusundan bağlantıda sertifika doğrulandı (TLS 1.3).
- Deneme teklifinin bildirimi yeniden gönderildi; panelde durum "E-posta gönderildi".
- Gelen kutusuna ulaştığı ve spam durumu **doğrulanmadı**.
- MX `10 mx.turkticaret.net`, SPF `v=spf1 include:_spf.turkticaret.net ~all`. DMARC kaydı yok. DKIM için yalnız `default` seçicisi sorgulandı ve kayıt bulunmadı.
- Hosting hesabında cPanel e-posta özelliği kapalıdır; posta kutuları TürkTicaret panelinden yönetilir.

## Kalanlar

1. Webmailde bildirimi açın; spam klasörüne de bakın.
2. TürkTicaret → **E-posta Yönetimi → Yönet → DKIM Kaydı** değerini ve bir DMARC kaydını onayınızla DNS’e ekleyin.

## Yerelde doğrulananlar

- Teklif kaydı e-postadan bağımsız saklanır; başarı mesajı kayıt sonrasında gösterilir.
- Posta ayarı yokken durum "yapılandırılmadı", gönderim hatasında "başarısız" olur; talep ekranından yeniden gönderilir (`tests/channels.php`).
- Bildirim HTML ve düz metin içerir, ek taşımaz; gönderen şirket adresi, yanıt adresi ziyaretçidir (bellek içi posta sürücüsüyle).
