# E-posta (SMTP) durumu · 10 Aralık 2026

## Sonuç: gerçek gönderim SINANMADI

- DNS sorunu giderildi: alan adı hosting paketine tanımlı değildi. TürkTicaret müşteri panelinden eklendi; ad sunucuları değiştirilmedi.
- Eklemeden sonra `8.8.8.8` ve `1.1.1.1` ile okunanlar: A kaydı hosting sunucusu, MX `10 mx.turkticaret.net`, SPF `v=spf1 include:_spf.turkticaret.net ~all`, `mail` alt adı TürkTicaret webmail.
- DMARC kaydı yok. DKIM için yalnız `default` seçicisi sorgulandı ve kayıt bulunmadı; sağlayıcının kullandığı seçici doğrulanmadı.
- `info@kristalgroups.com` kutusu henüz açılmadı. E-posta alınamaz ve gönderim sınanamaz.

## Yapılması gerekenler

1. TürkTicaret → **E-posta İşlemleri → Kurumsal E-posta Yönetimi** içinde `info@kristalgroups.com` kutusunu açın. Parolayı siz belirleyin.
2. Aynı ekrandaki DNS uyarısını ve **Kurulum** yönergesini kontrol edin; DKIM ve DMARC kayıtlarını sağlayıcının verdiği değerlerle ekleyin.
3. Sunucu, port ve güvenlik türünü **E-posta Kurulumu** ekranından aynen alın. Değer tahmin etmeyin.
4. Panel → **SMTP Ayarları**: değerleri ve parolayı siz girin. Sertifika doğrulaması açık kalır.
5. **SMTP test iletisi gönder**, ardından sitedeki formdan gerçek bir teklif gönderin. Kutuda konu `[Kristal Group] Yeni Teklif Talebi – KG-XXXXXXXX`, yanıt adresi ziyaretçi olmalı. SPF/DKIM/DMARC sonucunu iletinin başlıklarından kontrol edin.

## Yerelde doğrulananlar

- Teklif kaydı e-postadan bağımsız saklanır; başarı mesajı kayıt sonrasında gösterilir.
- Posta ayarı yokken durum "yapılandırılmadı", gönderim hatasında "başarısız" olur; talep ekranından yeniden gönderilir (`tests/channels.php`).
- Bildirim HTML ve düz metin içerir, ek taşımaz; gönderen şirket adresi, yanıt adresi ziyaretçidir (bellek içi posta sürücüsüyle).
