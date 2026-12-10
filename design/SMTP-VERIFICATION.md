# E-posta (SMTP) durumu · 10 Aralık 2026

## Sonuç: gerçek gönderim SINANMADI

- `kristalgroups.com` için `8.8.8.8` ve `1.1.1.1` DNS sunucuları `SERVFAIL` döndürdü; A, MX, TXT (SPF), DMARC ve DKIM kaydı okunamadı.
- `.com` kayıt otoritesi (RDAP): alan adı etkin, tescil 13.11.2026, bitiş 13.11.2027, son değişiklik 09.12.2026, ad sunucuları `NS1-3.TURKTICARET.NET`.
- `ns1.turkticaret.net` alan adı sorgusunu reddediyor (`Query refused`): ad sunucusunda bölge tanımlı görünmüyor.
- Sonuç: bu haliyle `info@kristalgroups.com` e-posta alamaz ve site alan adından açılmaz. DNS veya posta kaydı değiştirilmedi.

## Yapılması gerekenler

1. Alan adı panelinde (TürkTicaret) DNS bölgesini oluşturun veya ad sunucularını hosting sağlayıcısının verdiklerine yönlendirin.
2. cPanel → **Email Accounts** içinde `info@kristalgroups.com` kutusunu açın.
3. cPanel → **Email Deliverability** ekranında SPF, DKIM ve MX durumunu "Valid" yapın; DMARC kaydı ekleyin. [Kılavuz](https://docs.cpanel.net/cpanel/email/email-deliverability-in-cpanel/)
4. cPanel → **Connect Devices** ekranındaki sunucu, port ve güvenlik türünü aynen alın. [Kılavuz](https://docs.cpanel.net/cpanel/email/set-up-mail-client/) Değer tahmin etmeyin.
5. Panel → **SMTP Ayarları**: değerleri ve parolayı siz girin. Sertifika doğrulaması açık kalır.
6. **SMTP test iletisi gönder**, ardından sitedeki formdan gerçek bir teklif gönderin. Kutuda konu `[Kristal Group] Yeni Teklif Talebi – KG-XXXXXXXX`, yanıt adresi ziyaretçi olmalı. SPF/DKIM/DMARC sonucunu iletinin başlıklarından kontrol edin.

## Yerelde doğrulananlar

- Teklif kaydı e-postadan bağımsız saklanır; başarı mesajı kayıt sonrasında gösterilir.
- Posta ayarı yokken durum "yapılandırılmadı", gönderim hatasında "başarısız" olur; talep ekranından yeniden gönderilir (`tests/channels.php`).
- Bildirim HTML ve düz metin içerir, ek taşımaz; gönderen şirket adresi, yanıt adresi ziyaretçidir (bellek içi posta sürücüsüyle).
