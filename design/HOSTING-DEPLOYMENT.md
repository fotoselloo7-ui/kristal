# Hosting ve yayına alma · 10 Aralık 2026

## Durum

| Alan | Durum |
|---|---|
| Alan adı | `kristalgroups.com` hosting paketine tanımlandı, DNS çözümleniyor |
| Hosting / cPanel | TürkTicaret cPanel. Alan adı ve alt alan adı ekleme yalnız müşteri panelinden yapılabiliyor. Yalnız bu alan adına ait öğelere dokunulur. |
| PHP sürümü (sunucu) | 8.4.25 (web isteğiyle doğrulandı) |
| Uygulama yolu | `/home/HESAP/kristalgroups.com`, belge kökü `.../kristalgroups.com/public` (uygulama kuruldu; yönetici parolası ve cron adımı bekliyor) |
| Veritabanı | Oluşturuldu, tablolar ve başlangıç içeriği yüklendi |
| SSL | `https://kristalgroups.com` geçerli sertifikayla yanıt veriyor. HTTP → HTTPS 301 yönlendirmesi `public/.htaccess` ile çalışıyor. |
| Cron | Kurulmadı. `*/15 * * * * /PHP/YOLU /home/HESAP/apps/kristal/artisan schedule:run` |
| SMTP | Sınanmadı |
| Lisans | `netvera-corporate-cms` ürünü ve `kristalgroups.com` için ömür boyu lisans merkezde açıldı; anahtar henüz sitede etkinleştirilmedi |
| PHP eklentisi | Web ve terminal PHP 8.4; `intl` hesabın PHP 8.4 ayarına eklendi |
| Kurulum paketi | `storage/app/private/releases/netvera-kristal-group-v1.0.0.zip` (yerel, depoda yok) |
| Yedek (geliştirme) | `storage/app/private/backups/` |
| Yönetim adresi | Kurulumdan sonra `https://kristalgroups.com/admin` |
| Staging | Kurulmadı |

Eski WordPress sitesinin şu an nerede barındığı bu denetimde belirlenemedi. Varsa dosya ve veritabanı yedeği alınmadan hiçbir dosya silinmez.

## 1. Staging

1. TürkTicaret müşteri panelinden `test.kristalgroups.com` alt alan adı, cPanel'den ayrı veritabanı ve ayrı kullanıcı açın.
2. cPanel **Directory Privacy** ile parola koruması ekleyin. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `KRISTAL_INDEXING=false`, `SESSION_SECURE_COOKIE=true`.
3. Gerçek müşteri kaydı ve canlı sırları taşımayın. [KURULUM.md](../KURULUM.md) adımlarıyla kurun.
4. Kontrol listesi: form kaydı, SMTP, harita, yönetim girişi ve TOTP, lisans, cron, `storage:link`, 404 ve HTTPS yönlendirmesi.

## 2. Canlıya geçiş (onayınız olmadan yapılmaz)

1. Mevcut site varsa dosya ve veritabanı yedeğini sunucu dışına indirin.
2. Uygulamayı belge kökü dışında yeni bir klasöre açın; eski klasörü yerinde bırakın.
3. Yeni, boş veritabanı kullanın. Mevcut veritabanını sıfırlamayın. Uygulamayı taşıyorsanız `APP_KEY` değerini koruyun.
4. Belge kökünü (veya DNS A kaydını) yeni kuruluma çevirin; MX kayıtlarına dokunmayın.
5. Doğrulama sonrası `KRISTAL_INDEXING=true`, ardından `php artisan config:cache` ve Search Console'a site haritası.

## 3. Geri dönüş

Belge kökünü veya DNS A kaydını eski değerine alın. Yeni sürümdeki talepleri geri dönmeden önce SQL yedeğiyle saklayın. DNS değişikliğinden önce TTL değerini 300 saniyeye düşürün.

## Sizden gerekenler

Kurulum onayı, açık hosting oturumu (parolayı sohbete yazmayın, tarayıcıda siz girin), e-posta kutusu, lisans anahtarı ve ürün kodu onayı, istenirse Google API anahtarı, onaylı yasal metinler.
