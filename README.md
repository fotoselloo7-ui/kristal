# Kristal Group · NetVera Corporate CMS

Laravel 13, Filament 5, Blade ve MySQL/MariaDB ile kurumsal web sitesi. [Proje şartnamesi](PROJECT.md) ve [görsel uygulama şartnamesi](design/IMPLEMENTATION.md) tasarım ve yayın kurallarını içerir.

## Yerel ve cPanel kurulumu

PHP 8.3 veya üstü, Composer, MySQL/MariaDB ve Laravel'in PHP eklentileri gereklidir. Filament ve veritabanı için intl, pdo_mysql ve zip eklentilerini etkinleştirin.

1. Klonlanan projede composer install çalıştırın.
2. .env.example dosyasını .env adıyla kopyalayın. Veritabanı bilgilerini ve APP_URL adresini ayarlayın.
3. Yeni kurulumda php artisan key:generate, php artisan migrate --seed ve php artisan kristal:admin komutlarını çalıştırın. Mevcut kurulumda APP_KEY ve yönetici hesabını koruyup php artisan migrate --seed çalıştırın. Tohumlama mevcut içerikleri korur.
4. Medya yüklemelerinin sunulabilmesi için php artisan storage:link çalıştırın.
5. Yerel ön izleme için php artisan serve çalıştırın. Yönetim paneli /admin adresindedir.

cPanel'de site kökünü public/ klasörüne yönlendirin. Canlı ortamda APP_ENV=production, APP_DEBUG=false ve HTTPS kullanın. Uygulamanın storage/ ve bootstrap/cache/ klasörlerine yazma yetkisi gerekir. Dağıtımda Composer kurulumundan sonra php artisan migrate --seed --force ve php artisan optimize kullanılabilir.

## Yayın

- Filament’te **İçerikler** ekranından tür filtresiyle ana sayfa bölümleri, slayt, avantaj, menü, hizmet, ürün ve diğer içerikleri yönetin. Ana sayfa bölümlerinde sıra sayısı yerleşimi, durum ise görünürlüğü belirler. Kartları ana sayfaya almak için ilgili içeriğin **Ana sayfada göster** seçeneğini açın.
- **Site Ayarları** bölümünde yayınlanması doğrulanmış iletişim bilgilerini kullanın. İngilizce kayıtlar taslak olarak düzenlenebilir. Sitenin yayındaki dili Türkçedir.
- **Marka ve Görünüm Ayarları** bölümünde site ve panel logolarını, favicon'u, renkleri ve masaüstü ile mobil logo ölçülerini düzenleyin. Yükleme alanları seçilen görselleri ön izler. Kaydettikten sonra **Siteyi Ön İzle** düğmesi canlı PHP sayfasını açar. **Varsayılan Ayarlara Dön** onaylı görünüme dönmenizi sağlar. GitHub Pages ön izlemesi depodaki varsayılan görünümü kullanır.
- İletişim ve teklif formları kayıtları **Teklif ve Mesajlar** ekranına alır. SMTP için MAIL_MAILER=smtp, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS ve KRISTAL_INQUIRY_RECIPIENT değerlerini sunucuda ayarlayın. Panelde kaydedilen SMTP Ayarları bu değerlerin önüne geçer; güncel durum [SMTP doğrulaması](design/SMTP-VERIFICATION.md) belgesindedir.
- Yönetici ve editör girişinde uygulama tabanlı iki aşamalı doğrulamayı etkinleştirebilirsiniz. Kurulum zorunluluğu için KRISTAL_REQUIRE_TOTP=true ayarlayın ve yapılandırma önbelleğini yenileyin. Doğrulama sırları mevcut APP_KEY ile şifrelenir.
- **301 Yönlendirmeleri** ekranına eski URL envanterinden doğrulanan eşlemeleri girin. /sitemap.xml ve /robots.txt uçları yayın durumunu esas alır. Ölçüm etiketleri etkinleştirilecekse KRISTAL_ANALYTICS_ID veya KRISTAL_ADS_ID değerlerini tanımlayın. Etiketler tarayıcıda izin verildikten sonra yüklenir.

## SQL yedeği

php artisan kristal:backup veya panelde **Veritabanı Yedekleri** üzerinden tek SQL dosyası oluşturun. Sunucuda mysqldump veya mariadb-dump bulunmalıdır. Gerekirse tam yolu KRISTAL_MYSQLDUMP_BINARY ile ayarlayın. Yedekler storage/app/private/backups altında saklanır ve yönetici oturumuyla indirilebilir.

Geri yüklemeyi önce boş, ayrı bir veritabanında sınayın. Uygulamanın APP_KEY değerini ve yüklenen medya dosyalarını kendi özel yedeklerinizden koruyun. SQL yedeği ve yüklemeler depoya veya GitHub Pages dizinine eklenmez.

## Müşteri ön izlemesi

php artisan kristal:preview komutu Blade şablonlarından HTML ve gerekli dosyaları docs/ altına çıkarır. Dışa aktarım yalnızca depodaki örnek içerikleri kullanır. Form gönderimi ve yönetim işlemleri PHP sunucusunda çalışır.

[GitHub Pages ön izlemesi](https://fotoselloo7-ui.github.io/kristal/) · [Görsel kaynaklar](design/ASSETS.md)

## Test

php tests/smoke.php komutu için pdo_sqlite gereklidir. Test, geçici bellek veritabanında çalışır. Masaüstü ve mobil kabul kontrolleri için 320, 390, 768, 841, 1440 ve 1920 piksel genişliklerini kullanın.
