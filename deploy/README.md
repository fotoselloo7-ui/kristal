# cPanel kurulumu

## Sunucu ve dizin

- MultiPHP Manager üzerinden alan adının PHP sürümünü 8.3 veya üzeri seçin. PHP CLI ve web sürümlerinin eşleştiğini kontrol edin. Gerekli eklentiler curl, DOM, Fileinfo, GD (WebP desteğiyle), Intl, Mbstring, OpenSSL, PDO MySQL, XML, XMLWriter ve ZIP.
- Laravel proje dizinini örneğin `/home/HESAP/apps/kristal` altında tutun. Alan adının Document Root değerini `/home/HESAP/apps/kristal/public` olarak ayarlayın. cPanel ana alan adının Document Root alanını kilitliyorsa hosting sağlayıcısından bu eşlemeyi yapmasını isteyin. [cPanel alan adı dizinleri](https://docs.cpanel.net/knowledge-base/cpanel-product/how-domains-serve-content/)
- Hazır ZIP kullanılıyorsa arşivi proje köküne çıkarın ve `php artisan storage:link` çalıştırın. Kaynak depodan kurulumda önce `composer install --no-dev --optimize-autoloader` çalıştırın. HTTPS sertifikasını etkinleştirin.
- cPanel arşiv açıcı izinleri uygulamıyorsa dosya sahibini cPanel hesabı olarak ayarlayın. Uygulama dosyaları 0644, normal dizinler 0755, `storage/` ve `bootstrap/cache/` 0750, `storage/app/private/` 0700, gerçek `.env` 0600 olmalıdır. Farklı PHP kullanıcılarıyla çalışan hostinglerde sağlayıcının önerdiği sahiplik ve yetkileri kullanın.

## Hazır ZIP üretimi

Geliştirme veya derleme makinesinde `php artisan kristal:package` çalıştırın. Composer PATH üzerinde yoksa `--composer=/tam/yol/composer.phar` verin. Komut kilitli üretim bağımlılıklarını ve Filament varlıklarını ayrı bir çalışma dizininde hazırlar. Çıktı `storage/app/private/releases/netvera-kristal-group-v1.0.0.zip` yoluna yazılır. Arşivde hazır `vendor/`, kaynak dosyaları, derlenmiş statik dosyalar, tek SQL şeması ve örnek ortam yapılandırması bulunur. [Hızlı kurulum kılavuzu](../KURULUM.md)

## Temiz kurulum

1. cPanel'de boş bir MySQL/MariaDB veritabanı ve yalnızca o veritabanına yetkili kullanıcı oluşturun.
2. İsteğe bağlı olarak `deploy/install.sql` dosyasını boş veritabanına aktarın. Bu dosya şemayı ve Laravel migrasyon kayıtlarını içerir. Boş veritabanında web kurulumu şemayı kendisi oluşturabilir ve başlangıç içeriğini yükler. Mevcut sitenin yükseltmesinde yedek alın ve `php artisan migrate --force` çalıştırın.
3. `.env.example` dosyasından özel bir `.env` oluşturun. `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` için HTTPS adresi, `SESSION_SECURE_COOKIE=true` ve cPanel veritabanı değerlerini girin. `php artisan key:generate` çalıştırarak uygulama anahtarını oluşturun. Mevcut kurulumu taşırken mevcut uygulama anahtarını güvenli biçimde aktarın.
4. `php artisan kristal:install-token` komutunu çalıştırın. Üretilen özet satırını (tek tırnaklar dahil) özel `.env` dosyasına ekleyin ve `KRISTAL_INSTALL_ENABLED=true` ayarlayın. Düz metin kodu yalnız HTTPS üzerinden `/kurulum` formuna girin. Konfigürasyon önbelleği varsa önce `php artisan config:clear` çalıştırın.
5. Kurulum ekranında sunucu kontrollerini doğrulayın ve ilk yönetici hesabını oluşturun. Yönetici veya tamamlanma kaydı bulunan veritabanında kurulum ekranı kapanır. Ardından `KRISTAL_INSTALL_ENABLED=false` yapın, özet satırını temizleyin ve `php artisan config:cache` çalıştırın. Komut satırıyla kurulum yapmak için `php artisan migrate --force`, `php artisan db:seed --force` ve `php artisan kristal:admin` komutlarını sırayla çalıştırın.
6. HTTPS üzerinden yönetim paneline girin ve hesabın iki adımlı doğrulamasını kurun. Tüm yetkili kullanıcılar için zorunlu tutmak üzere `KRISTAL_REQUIRE_TOTP=true` ayarını kullanın.

## SMTP ve yedekler

Yönetim panelinde **Yedekleme ve Sistem → SMTP Ayarları** bölümünden sağlayıcının STARTTLS veya TLS bağlantısını kaydedin ve yetkili bir test adresine ileti gönderin. SMTP parolası uygulama anahtarıyla şifrelenir. Bu ekran etkinleşene kadar uygulama `.env` içindeki posta yapılandırmasını kullanır.

Panelden veya komut satırından `php artisan kristal:backup` ve `php artisan kristal:backup-media` komutlarıyla yedek alın. SQL yedeği `mysqldump` ya da `KRISTAL_MYSQLDUMP_BINARY` ile tanımlanan uyumlu istemciyi gerektirir. SQL ve medya ZIP dosyaları `storage/app/private/backups/` altında tutulur. Geri yüklemek için özel SQL yedeğini boş bir veritabanına aktarın ve ZIP içindeki `cms/` ağacını `storage/app/public/` altına açın. Geri yüklemeyi önce ayrı bir ortamda sınayın.

## NetVera lisansı

Laravel istemcisi referanstaki `/api/v1/activate`, `/api/v1/verify` ve `/api/v1/deactivate` istek sözleşmesini kullanır. Kristal Group veya Corporate CMS ürün kodunu NetVera operatörü ile doğrulayın ve yalnız doğrulandıktan sonra özel `.env` dosyasına `NETVERA_LICENSE_PRODUCT` olarak girin. `APP_URL` gerçek HTTPS alan adını içermelidir. Yönetici **Lisans Yönetimi** ekranından lisansı etkinleştirir. [NetVera referans istemcisi](https://github.com/fotoselloo7-ui/smm-panel-yazilimi/blob/5e637753cb4bea1f019b9adea7511d448266df68/application/libraries/Netvera_license.php)

cPanel cron üzerinden her 15 dakikada bir proje kökünde `php artisan schedule:run` komutunu çalıştırın. Başarılı kontrolden sonra sonraki kontrol 24 saat içinde yapılır. Geçici sunucu hatasında 72 saatlik süre son başarılı doğrulamadan hesaplanır ve lisansın bitiş tarihini aşmaz. Açık ret veya iptal toleransı sona erdirir. Üretimde halka açık PHP sayfaları doğrulanmış lisans ister. Yönetim girişi ve lisans ekranı kurtarma için erişilebilir kalır. GitHub Pages lisans istemcisinden bağımsızdır.

## Diller ve isteğe bağlı ölçüm

Türkçe kök adresleri kullanır. Dil Yönetimi'nde yabancı dili yayımlayın, sonra ilgili dilin içeriklerini kendi yönetim menülerinden yayımlayın. İçerikteki **Türkçe kaynak sayfa** alanı aynı sayfanın hreflang bağlantısını kurar. Türkçe dışındaki ana sayfa için yayımlanmış menü, hero bölümü ve slayt gerekir. Teklif ve iletişim formları dil bazında ayrıca etkinleştirilir. Çeviri kaynakları müşteri onayından sonra yayımlanır.

`KRISTAL_METRICS_ENABLED=true` ile birinci taraf ölçüm açılabilir. Sayaçlar açık izin sonrası günlük toplamları saklar. IP adresi, form alanları, kullanıcı kimliği ve ziyaret edilen URL ölçüm verisine yazılmaz. Oturum sayıları tarayıcı oturumlarını temsil eder. Kişi sayısı olarak değerlendirilmemelidir. Üretimde gizlilik metnini ve kullanılan üçüncü taraf etiketlerini yayın öncesinde doğrulayın.
