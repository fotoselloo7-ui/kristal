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
