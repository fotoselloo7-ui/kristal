# cPanel kurulumu

## Sunucu ve dizin

- MultiPHP Manager üzerinden alan adının PHP sürümünü 8.3 veya üzeri seçin. PHP CLI ve web sürümlerinin eşleştiğini kontrol edin. Gerekli eklentiler curl, DOM, Fileinfo, GD (WebP desteğiyle), Intl, Mbstring, OpenSSL, PDO MySQL, XML, XMLWriter ve ZIP.
- Laravel proje dizinini örneğin `/home/HESAP/apps/kristal` altında tutun. Alan adının Document Root değerini `/home/HESAP/apps/kristal/public` olarak ayarlayın. cPanel ana alan adının Document Root alanını kilitliyorsa hosting sağlayıcısından bu eşlemeyi yapmasını isteyin. [cPanel alan adı dizinleri](https://docs.cpanel.net/knowledge-base/cpanel-product/how-domains-serve-content/)
- Proje kökünde `composer install --no-dev --optimize-autoloader`, ardından `php artisan storage:link` çalıştırın. PHP kullanıcısına `storage/` ve `bootstrap/cache/` yazma yetkisi verin. HTTPS sertifikasını etkinleştirin.

## Temiz kurulum

1. cPanel'de boş bir MySQL/MariaDB veritabanı ve yalnızca o veritabanına yetkili kullanıcı oluşturun.
2. `deploy/install.sql` dosyasını boş veritabanına içe aktarın. Paket şemayı ve Laravel migrasyon kayıtlarını içerir. Kurulum ekranı başlangıç içeriğini yükler. Mevcut sitenin yükseltmesinde bunun yerine yedek alın ve `php artisan migrate --force` çalıştırın.
3. `.env.example` dosyasından özel bir `.env` oluşturun. `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` için HTTPS adresi, `SESSION_SECURE_COOKIE=true` ve cPanel veritabanı değerlerini girin. `php artisan key:generate` çalıştırarak uygulama anahtarını oluşturun. Mevcut kurulumu taşırken mevcut uygulama anahtarını güvenli biçimde aktarın.
4. `php artisan kristal:install-token` komutunu çalıştırın. Üretilen özet satırını (tek tırnaklar dahil) özel `.env` dosyasına ekleyin ve `KRISTAL_INSTALL_ENABLED=true` ayarlayın. Düz metin kodu yalnız HTTPS üzerinden `/kurulum` formuna girin. Konfigürasyon önbelleği varsa önce `php artisan config:clear` çalıştırın.
5. Kurulum ekranında sunucu kontrollerini doğrulayın ve ilk yönetici hesabını oluşturun. Yönetici veya tamamlanma kaydı bulunan veritabanında kurulum ekranı kapanır. Ardından `KRISTAL_INSTALL_ENABLED=false` yapın, özet satırını temizleyin ve `php artisan config:cache` çalıştırın. Komut satırıyla kurulum yapmak için `php artisan migrate --force`, `php artisan db:seed --force` ve `php artisan kristal:admin` komutlarını sırayla çalıştırın.
6. HTTPS üzerinden yönetim paneline girin ve hesabın iki adımlı doğrulamasını kurun. Tüm yetkili kullanıcılar için zorunlu tutmak üzere `KRISTAL_REQUIRE_TOTP=true` ayarını kullanın.

## SMTP ve yedekler

Yönetim panelinde **Yedekleme ve Sistem → SMTP Ayarları** bölümünden sağlayıcının STARTTLS veya TLS bağlantısını kaydedin ve yetkili bir test adresine ileti gönderin. SMTP parolası uygulama anahtarıyla şifrelenir. Bu ekran etkinleşene kadar uygulama `.env` içindeki posta yapılandırmasını kullanır.

Panelden veya komut satırından `php artisan kristal:backup` ve `php artisan kristal:backup-media` komutlarıyla yedek alın. SQL yedeği `mysqldump` ya da `KRISTAL_MYSQLDUMP_BINARY` ile tanımlanan uyumlu istemciyi gerektirir. SQL ve medya ZIP dosyaları `storage/app/private/backups/` altında tutulur. Geri yüklemek için özel SQL yedeğini boş bir veritabanına aktarın ve ZIP içindeki `cms/` ağacını `storage/app/public/` altına açın. Geri yüklemeyi önce ayrı bir ortamda sınayın.

## NetVera lisansı

NetVera tarafından onaylanan sözleşme geldiğinde uygulamanın `App\Contracts\LicenseAdapter` bağına gerçek bağdaştırıcıyı kaydedin. **Yedekleme ve Sistem** ekranı bu bağın durum metnini gösterir. Varsayılan kurulum lisans için ağ isteği göndermez. Uzak protokol, kimlik doğrulama ve lisans kuralları doğrulanmış sözleşme üzerinden eklenir.
