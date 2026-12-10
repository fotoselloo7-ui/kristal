# Kristal Group yönetim paneli

9 Aralık 2026 tarihli bağlayıcı tasarım kaynağı [admin-reference.png](admin-reference.png). Referansın SHA-256 değeri `cd68448e940a4edefd69dc35569268ac2ae01eb7156f4422d2cfd9eb38acf1d4`. Logoda [onaylı marka](logo-approved.png) ve yönetici tarafından yüklenmiş panel logosu için mevcut Marka ve Görünüm ayarları geçerli.

## Tasarım sistemi

| Bileşen | Koyu tema |
| --- | --- |
| Sayfa, sidebar, header | `#081521`, `#0D2030`, `#102535` |
| Kart, ikincil yüzey, kenarlık | `#112839`, `#173447`, `#294653` |
| Vurgu, ana ve ikincil metin | `#00CDEB`, `#F4F9FC`, `#A7BECD` |
| Başarı, uyarı, hata | `#36C99A`, `#E5B75C`, `#EF626D` |

- Yerel Poppins kullan. Normal metin 14 px, menü 13–14 px, sayfa başlığı 26–28 px, bölüm başlığı 16–18 px ve KPI değeri 30–34 px. Birincil ve ikincil metni açık temada da okunabilir tut.
- Sidebar 250 px ve daraltıldığında 72 px. Header 64 px. Ana alan masaüstünde kalan genişliğin tamamını, yatayda 24 px iç boşlukla kullanır. Kart arası 16 px, kart köşesi 8–10 px.
- Sidebar gerçek panel kaynaklarının yetkilerini kullanır. Aktif öğede 3 px vurgu çizgisi, turkuaz ikon ve etiket vardır. İkon ailesi Heroicons Outline.
- İlk kullanımda koyu tema açılır. Filament'in tema seçimi açık, koyu veya sistem ayarını tarayıcıda saklar. Marka vurgusu ve birincil buton renkleri doğrulanan marka değişkenlerinden alınır.
- KPI satırı dört karttır. Analiz ve içerik sağlığı ile hızlı işlemler ve sistem durumu masaüstünde yaklaşık 65/35 oranını kullanır. Mobilde iki KPI kolonu ve tek kolonlu kart akışı kullanılır. Ölçüm verisi yoksa boş durum gösterilir.
- Tablo, arama, filtre, durum etiketleri, seçim alanları, form sekmeleri, modallar, medya ve ana sayfa ızgaraları ortak panel değişkenlerinden beslenir. Mevcut Filament işlemleri üzerinden çalışır.
- Giriş masaüstünde endüstriyel soğutma görseli ile formu yan yana gösterir. Mobilde form tek kolon kalır. Giriş, TOTP, profil ve çıkış Filament'in mevcut güvenlik akışını kullanır.

## Uygulama ve doğrulama

- Panel teması `public/css/kristal/admin.css` dosyasındadır. Filament 5 üzerine desteklenen render hook ve panel ayarlarından yüklenir. CSS bağlantısı dosya değiştirme tarihine göre sürümlenir.
- 320, 390, 768, 1024, 1440 ve 1920 px genişliklerde gerçek oturum, hesaplanan stiller, navigasyon ve taşma kontrol edilir. Tema değişimi ve görünümün tekrar yüklemeden sonra saklandığı doğrulanır.
- Rol denetimi ve değişiklik gerektiren işlemleri yalıtılmış test verileriyle kontrol et. Gerçek müşterilerin taleplerini, kimlik bilgilerini ve sırları görüntü teslimine veya Git deposuna ekleme.
- Tasarım ekran görüntüleri yerel özel bir ZIP dosyasında teslim edilir. cPanel paketi panel CSS, Blade dosyaları ve Filament üretim varlıklarıyla yeniden doğrulanır.

## 9 Aralık 2026 uygulama denetimi

- Önceki panelde özel stil dosyası yükleniyordu. Tarayıcıdaki kayıtlı tema seçimi koyu stilleri devre dışı bırakabiliyordu. Ana alan 1280 px ile sınırlıydı ve 22 menü bağlantısının sekizinde ikon vardı.
- Yeni görünüm mevcut yönetici oturumunda koyu açıldı. 1920 px kontrolünde 250 px sidebar ve 32 ikonlu bağlantı görüldü. Temiz Chromium oturumunda 320, 390, 768, 1024, 1440 ve 1920 px genişliklerde yatay taşma ölçülmedi.
- Ayrı test veritabanında 31 yönetim rotası, altı kısayol, genel arama, bildirimler, tema seçimi, mobil navigasyon, içerik oluşturma ve yayımlama, çıkış ve TOTP doğrulandı. Editörün teklif, mesaj ve lisans ekranlarına erişimi engellendi. Referansla yan yana karşılaştırma ve teslim ekranları çalışan PHP panelinden alındı.

## 10 Aralık 2026 ekleri
- Yeni ekranlar mevcut panel bileşenlerini kullanır: **Konum ve Harita**, **Müşteri Yorumları**, **SEO Denetimi** (Site Yönetimi grubu).
- Durum özetleri `.kristal-admin-summary` ızgarasıyla gösterilir.
- SEO Denetimi puanı NetVera'nın kendi kontrol listesidir; arayüzde Google puanı olmadığı yazılır.
