# Kristal Group · cPanel kurulumu

Paket adı `netvera-kristal-group-v1.0.0.zip`. Hazır paket PHP uygulamasını, üretim bağımlılıklarını ve derlenmiş varlıkları içerir. Hosting üzerinde Composer veya Node gerekmez.

## Sunucu

| Ayar | Gereksinim |
|---|---|
| PHP | 8.3 veya üzeri. 8.4 önerilir. MultiPHP Manager ve terminal aynı sürümü kullanmalı. |
| PHP eklentileri | cURL, Ctype, DOM, Fileinfo, Filter, GD ve WebP desteği, Hash, iconv, Intl, JSON, Libxml, Mbstring, OpenSSL, PCRE, PDO ve PDO MySQL, Session, Tokenizer, XML, XMLReader, XMLWriter, ZIP. |
| Veritabanı | MySQL veya MariaDB. `utf8mb4` ve yalnız bu veritabanına yetkili ayrı kullanıcı. |
| Alan adı | HTTPS etkin. Belge kökü paket dizininin `public/` altı. Örnek `/home/HESAP/apps/kristal/public`. |
| Dosyalar | Uygulama dosyaları 0644. Uygulama sahibi `storage/` ve `bootstrap/cache/` alanlarına yazabilmeli. Özel arşiv dizini 0700, gerçek `.env` 0600. |
| Zamanlanmış işler | cPanel Cron Jobs üzerinden aktif PHP yürütülebilir dosyasıyla 15 dakikada bir `artisan schedule:run`. |
| Yedekleme ve posta | SQL yedeği için `mysqldump` veya uyumlu istemci ve veritabanı yetkileri. SMTP için sağlayıcıya giden TLS veya STARTTLS bağlantısı. |
| Teklif belgeleri | PHP için `upload_max_filesize=10M`, `post_max_size=64M` ve `max_file_uploads` en az 5. Web sunucusunda istek gövdesi sınırı en az 64 MB. |

cPanel ana alan adı belge kökünü panelden değiştirtmiyorsa eşlemeyi hosting sağlayıcısına yaptırın. Laravel kökünü ve `.env` dosyasını web kökünün dışında tutun. [cPanel alan adı ve belge kökü kılavuzu](https://docs.cpanel.net/knowledge-base/cpanel-product/how-domains-serve-content/)

## Temiz kurulum

1. ZIP'i web kökü dışındaki proje dizinine açın. Belge kökünü `public/` olarak ayarlayın ve SSL sertifikasını etkinleştirin.
2. cPanel'de boş veritabanı ve yetkili veritabanı kullanıcısı oluşturun. phpMyAdmin ile tek `deploy/install.sql` dosyasını içe aktarabilirsiniz. Boş veritabanında web kurulum ekranı migrasyonları uygulayabildiği için bu içe aktarma isteğe bağlıdır. Mevcut veritabanlarında temiz kurulum SQL'ini kullanmayın.
3. `.env.example` dosyasını özel `.env` olarak kopyalayın. `APP_ENV=production`, `APP_DEBUG=false`, doğrulanmış HTTPS `APP_URL`, `SESSION_SECURE_COOKIE=true`, veritabanı değerleri ve `KRISTAL_INSTALL_ENABLED=true` ayarlarını girin.
4. Proje kökünde aşağıdaki satırı bir kez çalıştırın. Çıktıdaki tırnaklı `KRISTAL_INSTALL_TOKEN_HASH` değerini özel `.env` dosyasına ekleyin.

   ```sh
   php artisan key:generate && php artisan storage:link && php artisan kristal:install-token
   ```

5. HTTPS üzerinden `/kurulum` ekranına gidip düz metin kurulum koduyla ilk yöneticiyi oluşturun. Kurulum başarılı olunca ekran kapanır. `KRISTAL_INSTALL_ENABLED=false` yapın ve özet değerini silin. Temiz pakette yapılandırma önbelleği bulunmaz. Sonradan önbellek kullandıysanız ayar değişikliklerinden sonra `php artisan config:cache` çalıştırın.
6. Yönetici olarak `/admin` paneline girin, TOTP'yi kurun ve kurtarma kodlarını özel olarak saklayın. SMTP ayarlarını kaydedip yetkili bir test adresine gönderim kontrolü yapın. TOTP'nin tüm yetkili hesaplara zorunlu kılınması için `KRISTAL_REQUIRE_TOTP=true` kullanın.

## cPanel Terminal ile kurulum

Paketi proje dizinine açtıktan sonra 2–5. adımların yerine tek komut yeterlidir:

```sh
bash deploy/server-setup.sh kristalgroups.com info@kristalgroups.com
```

Betik veritabanını ve `.env` dosyasını oluşturur, tabloları kurar, tek yöneticiyi açar ve cron satırını ekler. Parolaları gizli satırlara siz yazarsınız; yönetici parolası en az 12 karakterdir. Lisans yine panelden etkinleştirilir.

## Lisans ve yayına alma

NetVera operatörü ürün kodunu doğruladığında `NETVERA_LICENSE_PRODUCT` alanına girin. Üretimde kamu sayfalarının açılması için **Lisans Yönetimi** ekranından bu alan adına ait lisansı etkinleştirin. Yönetim ekranları lisans kurtarması için erişilebilir kalır. Cron komutunda cPanel'in doğru PHP yolu ile proje kökünü kullanın. HTTPS, canonical alan adı, hedef yönlendirmeler, SMTP ve yedekten dönüşü hostingde sınayın.

Mevcut kurulu veritabanına eski adres eşleştirmelerini eklemek için `php artisan db:seed --class=LegacyRedirectSeeder --force` çalıştırın. Bu komut mevcut 301 kayıtlarını korur. İlk web kurulumunda eşleştirmeler otomatik eklenir.

Mevcut bir kurulumu güncellerken veritabanını ve gerekiyorsa `storage/app/private/inquiry-documents` dizinini özel olarak yedekleyin. Yeni sürüm dosyalarını yükledikten sonra `php artisan migrate --force` çalıştırın. Bu dizini web köküne bağlamayın. Teklif belgeleri mevcut genel medya yedeğine dahil değildir.

Kurulum paketindeki on editoryal yazıyı ve medya kayıtlarını eklemek için proje kökünde `php artisan kristal:blog-import` çalıştırın. Yazılar taslak olarak eklenir. Mevcut bir yazının üzerine yazılmaz ve üretim yayını Blog Yönetimi'nden onaylanır.

## 10 Aralık 2026 güncellemesi

- Mevcut kurulum: yedek alın, dosyaları yükleyin, `php artisan migrate --force` çalıştırın. Yeni sayfa metinleri için bir kez `php artisan kristal:content-import`; panelde düzenlenmiş sayfalar değişmez.
- Temiz kurulumda sayfa metinleri başlangıç verisiyle gelir.
- E-posta: önce cPanel'de `info@kristalgroups.com` kutusunu açın, **Connect Devices** değerlerini **SMTP Ayarları** ekranına girin ve test iletisi gönderin.
- Arama motorları: `.env.example` içinde `KRISTAL_INDEXING=false` gelir. Yayın kontrolleri bittikten sonra `true` yapın.
- Google yorumları isteğe bağlıdır: `GOOGLE_PLACES_API_KEY` yalnız sunucu `.env` dosyasında durur. Ücretli bir Google Cloud hizmetidir.
- `APP_URL=https://kristalgroups.com` olmalıdır; e-postadaki panel bağlantısı bu değerden üretilir.

[Ayrıntılı dağıtım ve yedekleme kılavuzu](deploy/README.md) · [Yönetim kılavuzu](ADMIN-KULLANIM.md)
