# Kristal Group · Teslimat

Bu teslimat `15efeb1` sürümündeki onaylı görsel düzeni temel alır. PHP sitesi ve yönetim paneli hazır ZIP ile dağıtılır. GitHub Pages ön izlemesi ayrı, statik ve `noindex` olarak kalır.

Hazır ZIP proje içindeki özel `storage/app/private/releases/netvera-kristal-group-v1.0.0.zip` yolundadır. Yayımlanan kaynak deposunda ve GitHub Pages ön izlemesinde dağıtım ZIP’i bulunmaz.

- [Kurulum](KURULUM.md)
- [Yönetim kullanımı](ADMIN-KULLANIM.md)
- [Ölçümler ve doğrulama](design/VERIFICATION.md)
- [Değişiklik günlüğü](CHANGELOG.md)
- [Müşteri ön izlemesi](https://fotoselloo7-ui.github.io/kristal/)

## 10 Aralık 2026 durumu

**Site 10 Aralık 2026'da https://kristalgroups.com adresinde yayına alındı.** Statik ön izleme ayrı ve `noindex` kalır.

| Konu | Durum |
|---|---|
| Alan adı | `kristalgroups.com` yayında; HTTPS ve HTTP yönlendirmesi çalışıyor. 32 sayfa, 19 diğer bağlantı ve 47 dosya kontrol edildi; hepsi 200. |
| E-posta | `info@kristalgroups.com` açık; site teklif bildirimini gönderiyor. Gelen kutusu teslimi ve DKIM/DMARC doğrulanmadı: [SMTP durumu](design/SMTP-VERIFICATION.md) |
| Hosting | cPanel üzerinde kurulu; zamanlanmış görev tanımlı. Staging kurulmadı: [yayın planı](design/HOSTING-DEPLOYMENT.md) |
| Müşteri yorumları | Panelden gerçek yorum girilip yayımlanır; hiç yorum eklenmedi. Google seçeneği için API anahtarı ve Place ID bekliyor: [entegrasyon](design/GOOGLE-INTEGRATION.md) |
| Lisans | Ömür boyu lisans sitede doğrulandı |
| Metin uzunluğu | Başlık ve tablolar hariç hizmet sayfaları 600–970, ürünler 520–580, uygulamalar 150–170 kelime; hedefin altında |
| Görseller | Yeni görsel üretilmedi; mevcut üretilmiş görseller kullanılıyor, sitede "temsili" etiketi kaldırıldı. Hizmet ve ürün kapakları 440×440 |
| Yasal metinler | Firma bilgisi ve müşteri onayı bekliyor |

Sayfa bazlı rapor: [SEO-AUDIT](design/SEO-AUDIT.md) · [anahtar kelime haritası](design/KEYWORD-MAP.md) · [araştırma](design/SEO-RESEARCH.md). Ekran görüntüleri yereldeki `storage/app/private/kristal-ekran-goruntuleri-20261210.zip` dosyasındadır.

## Firma içeriği

Doğrudan eski ana sayfa, robots ve site haritası istekleri denetim sırasında zaman aşımına uğradı. Aşağıdaki karşılaştırma arama dizininde erişilen firma sayfalarını ve projede daha önce onaylanan kartviziti esas alır. Tam bir WordPress URL envanteri için eski sunucunun site haritası veya dışa aktarımı gerekir.

| Alan | Sonuç |
|---|---|
| Hizmetler | Soğuk odalar, depolama, atmosfer kontrollü muhafaza, şoklama, soğuk zincir ve gıda uygulamaları eski yayınla örtüşüyor. Su soğutma, meyve olgunlaştırma, dondurma ve deniz ürünleri için eski ayrı sayfalar bulunuyor. Bunların ayrıntıları müşteri onayı bekliyor. |
| Ürünler | Eski yayında raf, hava perdesi ve soğuk oda kapısı geçiyor. Kapılar yeni portföyde yer alıyor. Raf ve hava perdesi için ayrı yeni ürün kaydı açılmadı. Kompresör, evaporatör ve soğutma gruplarının model listesi ve teknik belgeleri müşteri tarafından doğrulanmalı. |
| Kurumsal | Endüstriyel soğutma, iklimlendirme, projelendirme ve kurulum iki kaynakta örtüşüyor. Eski sayfa altlığındaki yasal şirket adı ile projede onaylanan kartvizit unvanı farklı. Fatura veya ticaret sicili unvanı isteniyor. |
| İletişim | 10 Aralık 2026 onaylı bilgiler yayında: telefon ve WhatsApp `0541 225 10 07`, e-posta `info@kristalgroups.com`. Açık adres onay bekliyor. |
| İddialar ve görseller | Eski ana sayfadaki deneyim süresi, referans logoları, sertifika ve garanti iddiaları için destekleyici belge bekleniyor. Mevcut üretilmiş görseller müşteri talebiyle etiketsiz gösteriliyor; tamamlanmış proje kanıtı olarak sunulmuyor. Gerçek fotoğraflar geldikçe değiştirilmeli. |

[Eski ana sayfanın dizin kaydı](https://www.kristalgroups.com/) · [Kurumsal sayfa](https://www.kristalgroups.com/kurumsal/) · [Eski raf sayfası](https://www.kristalgroups.com/soguk-oda-raflari/)

### Eski URL envanteri ve 301 karşılıkları

| Eski dizin adresi | Yeni karşılık | Geçiş kararı |
|---|---|---|
| [Ana sayfa](https://www.kristalgroups.com/) | `/` | Aynı adres |
| [Kurumsal](https://www.kristalgroups.com/kurumsal/) | `/kurumsal` | Aynı içerik rotası |
| [Hızlı soğutma ve şoklama](https://www.kristalgroups.com/hizli-sogutma-soklama-odalari/) | `/hizmetler/soklama` | 301 |
| [Lojistik amaçlı soğuk odalar](https://www.kristalgroups.com/lojistik-amacli-soguk-odalar/) | `/uygulamalar/soguk-zincir` | 301 |
| [Yaş meyve ve sebze muhafaza](https://www.kristalgroups.com/yas-meyve-sebze-muhafaza-odasi/) | `/uygulamalar/gida-tarim-depolama` | 301 |
| [Soğuk oda rafları](https://www.kristalgroups.com/soguk-oda-raflari/) | Ürün kaydı bekleniyor | Eşdeğer ürünle eşleştirilecek |
| [Su soğutma sistemleri](https://www.kristalgroups.com/su-sogutma-sistemleri/) | Hizmet kaydı bekleniyor | Eşdeğer hizmetle eşleştirilecek |
| [Meyve olgunlaştırma](https://www.kristalgroups.com/meyve-olgunlastirma-odasi/) | Uygulama kaydı bekleniyor | Eşdeğer uygulamayla eşleştirilecek |
| [Dondurma muhafaza](https://www.kristalgroups.com/dondurma-muhafaza-odasi/) | Uygulama kaydı bekleniyor | Eşdeğer uygulamayla eşleştirilecek |
| [Deniz ürünleri muhafaza](https://www.kristalgroups.com/deniz-urunleri-soguk-hava-deposu/) | Uygulama kaydı bekleniyor | Eşdeğer uygulamayla eşleştirilecek |

Üç 301 kuralı temiz kurulumun başlangıç verisine eklenir. Mevcut kurulumlar için [kurulum kılavuzundaki seeder komutunu](KURULUM.md) kullanın. Canlı WordPress sunucusu yeni Laravel uygulamasına geçene kadar bu kurallar eski sunucuda çalışmaz.

## NetVera ürün kaydı

| Alan | Öneri veya gereksinim |
|---|---|
| Ürün adı | NetVera Corporate CMS |
| Ürün kodu | `netvera-corporate-cms`. Merkezde kayıtlı; canlı sitede doğrulandı. |
| Uygulama sürümü | `1.0.0` |
| Lisans türleri | Süreli lisans ve ömür boyu lisans. Aktivasyon belirli bir kurulum kimliği ve alan adına bağlanır. |
| Kimlik | `install_id` 32 karakterlik rastgele hex değeridir. `domain`, `APP_URL` alan adından üretilir. Başındaki `www.` kaldırılır, diğer alt alan adları korunur. |
| HTTPS API | `POST /api/v1/activate`, `POST /api/v1/verify`, `POST /api/v1/deactivate`. JSON isteklerinde `license_key`, `product_slug`, `domain`, `install_id` bulunur. Aktivasyon ayrıca `site_url`, `app_version`, `server_ip` ve `php_version` gönderir. |
| Başarılı yanıt | Aktivasyon ve doğrulama, HTTP 200 ile `license_status: active` döndürür. Ömür boyu lisans için `license_type: lifetime`, süreli lisans için geçerli tarih içeren `expires_at` gerekir. Deaktivasyonun onayı HTTP 200 ve `success: true` ile iletilir. |
| Ret yanıtı | `invalid`, `expired`, `suspended`, `revoked`, `domain_mismatch` ve `product_mismatch` gibi açık durumlar çevrimdışı toleransı kapatır. |
| Doğrulama | Başarılı kontrolün ardından 24 saat. Bağlantı hatasında tolerans son doğrulamadan itibaren en fazla 72 saat ve lisans bitişiyle sınırlı. |

Prodüksiyon aktivasyonu için NetVera operatörü ürün kodunu merkezde oluşturmalı, gerçek HTTPS alan adını tanımlamalı ve yetkili süreli ile ömür boyu test lisansları sağlamalıdır. Önerilen kod örnek ortam dosyasına aktif değer olarak yazılmadı. [Lisans merkezi](https://lisans.netvera.tr/) · [API sözleşmesinin referans istemcisi](https://github.com/fotoselloo7-ui/smm-panel-yazilimi/blob/5e637753cb4bea1f019b9adea7511d448266df68/application/libraries/Netvera_license.php)

## Müşteriden beklenen içerik ve belgeler

- Ticaret sicili veya fatura unvanı ve güncel ofis adresi.
- Hizmet ve ürün listelerinin onayı. Ürün modelleri, teknik föyler, kullanım koşulları ve PDF kataloğu.
- Kullanım izni olan gerçek tesis, ekipman ve proje fotoğrafları. Proje adı ve müşteri referansını yayımlama izni.
- Yayımlanabilir sertifikalar ile deneyim veya garanti iddialarını doğrulayan belgeler.
- Onaylı gizlilik, çerez ve KVKK metinleri ile yayımlanacak yabancı dil çevirileri.
- Eski WordPress sitemap veya URL dışa aktarımı, cPanel yetkileri, SMTP test hesabı ve NetVera ürün kaydı.
