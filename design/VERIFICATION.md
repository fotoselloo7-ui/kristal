# Uygulama doğrulaması

## Görsel

Chrome ile 320, 390, 768, 841, 1440 ve 1920 px genişliklerinde tam sayfa ekran görüntüleri alındı. Her genişlikte sayfa yatay taşma olmadan açıldı. Ana sayfada bir H1 bulundu. Slayt seçim düğmeleri ve klavye okları, mobil menü ve Escape ile kapanma, ürün okları ve iki yönde kart sıralaması sınandı.

841 px maket ve uygulama yan yana incelendi. Maket 1.870 px, uygulama 1.896 px yüksekliğindedir. Karşılaştırma sonrasında üst bar 28 px'e indirildi, hizmet kartlarının üst boşluğu düzeltildi ve uygulama bölümündeki görsel açıklaması masaüstünde başlıkla aynı alana alındı. Bölüm sırası, dört sütunlu hizmet, ürün ve uygulama kartları, kurumsal alanın diyagonal sınırı ve dört sütunlu alt bilgi korundu.

Fotoğraflar temsili üretimlerdir. Onaylı daireli K logosu başlıkta ve alt bilgide kullanılır. Yayın içeriğinde şartnamede doğrulanan iletişim bilgileri yer alır. Onaylı tanıtım filmi bulunmadığı için iki slayt düğmesinden ikincisi hizmet sayfasına açılır.

## Teknik

- 37 statik HTML sayfası ve bunların /kristal/ altındaki iç bağlantıları HTTP 200 döndü. Ön izlemenin örnek içerik üzerinden üretildiği ve taslakları içermediği ayrıca sınandı.
- PHP 8.3 üzerinde SQLite bellek testi ve geçici MariaDB şemasında tarayıcı testi çalıştırıldı. Yönetici ve editör erişimleri, taslak ve ileri tarihli kayıtların gizliliği, içerik oluşturma, düzenleme, yayın ve silme, form doğrulaması, CSRF, 301 ve XML site haritası kontrol edildi.
- Bir MariaDB SQL yedeği boş bir geçici şemaya geri yüklendi. Kaynak ve hedefte 48 içerik kaydı doğrulandı.
- TOTP ile giriş tarayıcıda doğrulandı. Ölçüm etiketi, ilk ziyaret ve ret sonrası yüklenmedi. Açık izin verildikten sonra isteğin gönderildiği taklit uç noktada gözlendi.
- Yerel statik ön izlemede Lighthouse mobil performansı 98, erişilebilirlik 100, LCP 2,3 sn ve CLS 0,024 ölçüldü. Ön izlemede noindex etkin olduğu için SEO kabul ölçümü üretim ortamında yapılmalıdır. Üretim INP verisi bulunmuyor.

## Üretim için bekleyenler

Yayımlanacak gerçek tesis ve proje görselleri, müşteri referansları, katalog dosyaları, yasal metinler ve dil çevirileri onay bekliyor. Gerçek SMTP gönderimi, cPanel kurulumu, önceki URL envanteri ve üretim performansı ayrı ortam verileri gerektirir.

## Marka ve görünüm

- Tarayıcıda yönetici girişi, dört görsel yükleme ve ön izleme, logo değiştirme ve varsayılanlara dönme doğrulandı. Eski yüklemeler değiştirme ve sıfırlama sonrasında depodan kaldırıldı. Yetki testi editör erişimini reddetti.
- Yerel PHP sitesindeki 37 sayfa özel ayarlarla kontrol edildi. Altı ekran genişliğinde logo sınırları, renkler, favicon ve yatay taşma kontrol edildi. Varsayılan görünümde ana sayfa bölümlerinin sırası ve yükseklikleri korundu.
- Onaylı logo dosyasının dış pikselleri yaklaşık #00050F ile #001520 aralığındadır. Yumuşak kenar maskesi ile header ve footer geçişi CSS üzerinden uygulandı. Onaylı PNG ve WebP dosyalarının baytları korundu.
- Yerel marka ayarları etkinken dışa aktarım çalıştırıldı. Statik ana sayfanın sağlama toplamı aynı kaldı.

## 8 Aralık 2026 teslim doğrulaması

- Onaylı `9328bd3` sürümüyle 320, 360, 390, 414, 768, 841, 1440 ve 1920 px genişliklerde ana sayfa tam ekran karşılaştırmasında piksel farkı bulunmadı. Chrome'da 38 Türkçe rotanın 304 rota ve genişlik birleşimi tek H1 ve yatay taşma açısından geçti. İzole İngilizce başlıkta 320 ve 1440 px taşma kontrolü yapıldı. Dil seçici, Escape ve mobil menü tarayıcıda sınandı.
- İzole SQLite ve MariaDB üzerinde Türkçe kök adresler ile İngilizce, Rusça ve Almanca önekler, Fransızca dil ekleme, pasif dil ve taslak içerik erişimi, çevrilmiş form etiketleri, canonical, hreflang, sitemap ve eski çeviri adresinden 301 sınandı. Yabancı dilde deneme metinleri yalnız geçici test veritabanında kullanıldı. Statik dışa aktarım bu kayıtları içermedi.
- Yönetici ve editör izinleri, TOTP, yönetici profilinde hatalı geçerli parolanın reddi ve yeni parola ile giriş tarayıcıda sınandı. Formda CSRF, sahte web sitesi alanının reddi ve geçerli başvuru doğrulandı. Blade betik metnini kaçışlayarak gösterdi. Medya testi geçerli WebP üretimini, sahte JPG uzantısının reddini ve kullanımda olan görselin korunmasını denetledi.
- Yönetim Merkezi gerçek içerik ve talep sayaçlarını gösterdi. Ölçüm izni verilmeden sayım reddedildi. Telefon, WhatsApp, teklif ve iletişim olayları, başarılı form gönderimi ve izin geri çekildikten sonra sayımın durması sınandı.
- ZIP manifestinde kaynaklar, üretim `vendor/`, Filament CSS/JS, tek kurulum SQL'i, örnek ortam dosyası ve kılavuz doğrulandı. ZIP'ten çıkarılan uygulama Composer çalıştırmadan açıldı ve yapılandırma önbelleği oluşturdu. Ayrı MariaDB şemasına alınan SQL yedeğinden 48 kayıt döndü. Geri yüklenen medyanın SHA-256 değeri kaynakla eşleşti. SMTP STARTTLS ve kimlik doğrulama yerel test sunucusunda çalıştı.
- NetVera referans istemcisi `5e63775` üzerinden aktivasyon, doğrulama ve deaktivasyon istek sözleşmesi incelendi. Mock testler kurulum/alan adı bağı, süreli ve ömür boyu durum, şifreli anahtar, 24 saatlik kontrol aralığı, 72 saat sınırı, açık iptalde toleransın reddi ve deaktivasyonu kapsadı. İzole süresi dolmuş lisansla kamu sitesi 503 dönerken Filament giriş GET/POST ile yetkili lisans yönetimi açıldı. [Referans istemci](https://github.com/fotoselloo7-ui/smm-panel-yazilimi/blob/5e637753cb4bea1f019b9adea7511d448266df68/application/libraries/Netvera_license.php)
- Üretim doğrulaması için NetVera merkezinde Kristal Group veya Corporate CMS ürün kodu, yetkili test lisansı, gerçek cPanel ve gerçek SMTP hesabı bekleniyor. Merkezin açık sayfası giriş ekranıdır ve referans yalnız SMM ürün kodunu doğrular. Gerçek firma çevirileri, proje fotoğrafları, kataloglar ve yasal metinler müşteri onayı bekliyor.

## 8 Aralık 2026 · 1.0.0 son denetimi

### Tasarım ve yönetim

- `15efeb1` temelinde 320, 360, 390, 414, 768, 841, 1440 ve 1920 px genişliklerde toplam 304 rota ve ekran genişliği birleşimi denetlendi. 404 dahil 38 rota açıldı ve yatay taşma gözlenmedi. Sekiz genişlikte ana sayfanın tam ekran karşılaştırmasında piksel farkı görülmedi. Hizmet kartlarında sabit ölçüler, üst orta ikon, marka rengi, hover, klavye odağı ve dokunmatik ekran davranışı tekrar doğrulandı.
- Chrome ile 30 yönetim ekranı 1440, 320, 390 ve 768 px genişliklerde açıldı. Yatay sayfa taşması gözlenmedi. İçerik türlerinde ekleme, düzenleme ve silme, ana sayfa ve slider yönetimi, taslak ön izleme, WebP yükleme ve kütüphane seçimi, marka resmi kaydetme ve varsayılana dönüş, dil ekleme ve yayınlama, SEO, talep durumu, yetkiler ve parola değiştirme sınandı.
- SQL ve medya yedeği panelden üretildi. Dosya indirme yöneticide başarılı oldu ve editör ile misafire kapalı kaldı. SMTP ayar formundan yerel test sunucusuna kimlik doğrulamalı STARTTLS gönderimi yapıldı.

### İçerik, SEO, GEO ve AIO

- Türkçe başlangıç içeriğindeki 37 sayfada benzersiz başlık ve açıklamalar, tek H1, başlık sırası, canonical, hreflang, Open Graph, JSON-LD, breadcrumb ve ALT öznitelikleri kontrol edildi. Dizinlenebilir 32 adresin canonical kümesi sitemap ile eşleşti. İç link hedefleri ve 23 görsel/OG adresi yerelde HTTP 200 döndü. Boş içerik grupları indeks dışı.
- Üretim benzeri mock lisans senaryosunda canonical, sitemap ve robots yapılandırılmış site kökenini kullanıyor. Statik ön izlemede her sayfa `noindex` olarak kalır. Açıklamalar gerçek sayfa konusunu yansıtır. Temsili fotoğraflar müşteri tesisi veya tamamlanmış proje kanıtı olarak kullanılmaz. Arama sıralaması ve yapay zekâ yanıtı görünürlüğü ölçülmedi.
- Eski firma sitesine doğrudan bağlantı zaman aşımına uğradı. Arama dizini üzerinden bulunan 10 URL ve veri karşılaştırmaları teslimat belgesinde kayıtlı. Üç yönlendirme hem sondaki eğik çizgiyle hem onsuz 301 döndürdü. [Firma ve 301 envanteri](../TESLIMAT.md#eski-url-envanteri-ve-301-karşılıkları)

### Mobil Lighthouse 13.7.0

Ölçümler yerel, izole PHP ortamında standart mobil simülasyonla yapıldı. İlk tur tarayıcı regresyonuyla çakıştı. Aşağıdaki değerler ayrı ölçüm turundan ve liste görseli önceliklendirmesi sonrası tekrar ölçülen iki listeden gelir. Üretim kullanıcı verisi veya INP ölçümü yoktur.

| Sayfa | Performans | SEO | LCP | CLS |
|---|---:|---:|---:|---:|
| Ana sayfa | 97 | 100 | 2,48 sn | 0,000 |
| Hizmetler | 100 | 100 | 1,66 sn | 0,000 |
| Endüstriyel Soğutma | 100 | 100 | 1,43 sn | 0,000 |
| Ürünler | 100 | 100 | 1,50 sn | 0,0005 |
| Hakkımızda | 100 | 100 | 1,05 sn | 0,000 |
| İletişim | 99 | 100 | 1,05 sn | 0,072 |

### Güvenlik ve yayın kapıları

- `composer audit --locked --no-dev` bilinen bir duyuru veya terk edilmiş bağımlılık bildirmedi. PHP 8.3.37 için kilitli üretim platform kontrolü geçti. SQL çağrıları kaynakta gözden geçirildi. Kullanıcı girdileri Eloquent sorgularına bağlı değerler olarak aktarılıyor. Ham seçimin metni sabit.
- Kurulum token doğrulaması ve otomatik kilit, yönetici ile editör erişim ayrımı, CSRF, Blade çıktı kaçışı, dosya türü doğrulaması, yükleme sınırları, kullanılan medyanın korunması, TOTP ve güncel parola kontrolü yeniden sınandı.
- NetVera mock testlerinde süreli ve ömür boyu lisans, alan adı/kurulum bağı, 24 saat kontrolü, 72 saat toleransı, açık iptal ve deaktivasyon geçti. Üretim merkezinde önerilen `netvera-corporate-cms` kodu ve gerçek lisans henüz doğrulanmadı. [Ürün kaydı gereksinimleri](../TESLIMAT.md#netvera-ürün-kaydı)

### Hazır paket

- `netvera-kristal-group-v1.0.0.zip` özel sürümler dizininde üretildi. 14.384 arşiv girdisi incelendi. Üretim bağımlılıkları, derlenmiş varlıklar, Türkçe kılavuzlar, `.env.example` ve yalnız bir SQL şeması doğrulandı. SQL içindeki tek kayıt grubu migrasyon geçmişiydi. Arşivde gerçek ortam dosyası, test veritabanı, anahtar, özel yedek veya Git geçmişi bulunmadı.
- ZIP temiz dizine açıldı. Composer çalıştırmadan web kurulum ekranı boş MariaDB veritabanında kurulum yaptı, otomatik kilitlendi ve yeni 301 kuralı çalıştı. Ayrı sınamada paketteki SQL içe aktarıldı. SQL yedeği başka boş şemaya geri yüklendi ve 48 içerik döndü. Medya geri yüklemesinin SHA-256 değeri kaynakla eşleşti.
- Çıkarılan pakette izole süresi dolmuş lisansla halka açık sayfa HTTP 503 döndürdü. Yönetici giriş GET ve POST işlemleri ile etkinleştirme ve manuel kontrol düğmelerini içeren yetkili lisans ekranı açıldı. NetVera üretim aktivasyonu, gerçek cPanel yapılandırması ve müşterinin SMTP hesabı bu yerel doğrulamanın dışındadır.

## 10 Aralık 2026 denetimi

Ortam: PHP 8.3, yerel MariaDB (site), geçici SQLite kopyası (yönetim paneli), Chrome.

- `tests/smoke.php`, `tests/blog.php`, `tests/channels.php` geçti.
- Site haritasındaki 43 sayfa 320, 360, 390, 414, 768, 1024, 1440 ve 1920 px'te otomatik tarandı: yatay taşma, kırılan buton, birden fazla H1 ve eksik ALT bulunmadı. 260 iç bağlantı ve 67 görselde kırık yok.
- Statik ön izleme: 48 HTML, tümü noindex, kırık yol, POST formu veya sır benzeri değer yok.
- Tarayıcıdan ana sayfa formu gönderildi; kayıt ve talep numarası oluştu, test kaydı silindi.
- Mobil 360 px: hizmet ön seçimi çalıştı; form odağında dock ve WhatsApp gizlendi; dock hedefleri 63×59 px.
- Harita iframe'i yüklendi; işletme ve yol tarifi bağlantıları doğru işletmeyi açtı.
- Yönetim: 27 ekran 1440 ve 390 px'te HTTP 200 ve taşmasız. İki hizmet kaydı panelden kaydedildi; paylaşım görselinin silinmesi bulunup düzeltildi. TOTP bu turda yeniden sınanmadı.
- Lighthouse mobil (yerel): ana sayfa erişilebilirlik 100, en iyi uygulamalar 100, SEO 100. Hizmet detayı aynı üçünde 100; CLS 0,104 idi, font ön yüklemesinden sonra tarayıcı ölçümünde 0.
- Performans (412 px, Slow 4G, 4× CPU, tek işlemli yerel PHP sunucusu): LCP ana sayfa 2,54–2,57 sn, hizmet 2,33 sn, ürün 2,21 sn; CLS ≤ 0,001. Ana sayfa 2,5 sn hedefinin hemen üstündedir. Lighthouse performans puanı ve INP ölçülmedi; üretim sunucusunda tekrar ölçülmelidir.
- JSON-LD blokları ayrıştırıldı; Google Zengin Sonuç Testi ve Schema Markup Validator canlı adres olmadığı için çalıştırılmadı.
