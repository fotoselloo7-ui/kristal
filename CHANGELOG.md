# Değişiklik günlüğü

## 1.0.0 · 10 Aralık 2026

- On blog yazısı İngilizce, Almanca, Rusça ve Arapça yayımlandı; ilgili yazı bağlantıları aynı dilde kalır, dillerin ana sayfa arama başlığı ve açıklaması çevrildi (14 Aralık 2026).
- İngilizce, Almanca, Rusça ve Arapça dilleri: menü, ana sayfa, hizmet, ürün, uygulama ve kurumsal sayfalar; Arapça sağdan sola; `kristal:translate` komutu (14 Aralık 2026).
- Telefonda küçük menü düğmesi ve açılış animasyonu; hizmet kartları yan yana iki, her başlık iki satır (14 Aralık 2026).
- Telefonda "Bu sayfada" listesi alt alta düzenli satırlar (14 Aralık 2026).
- Telefonda üst şeride sağa hizalı e-posta adresi (14 Aralık 2026).
- En alttaki site haritası bağlantısı yerine NetVera imzası; panelde "Footer (Alt Bölüm)" sayfası (14 Aralık 2026).
- Sosyal medya ikonları küçültüldü (14 Aralık 2026).
- Sosyal medya hesapları eklendi (Instagram): footer ve telefonda üst menü yanında ikonlar; panelde "Sosyal Medya" sayfası (14 Aralık 2026).
- Telefonda harita OpenStreetMap sokak görüntüsü oldu; hizmet kartlarındaki sıra numaraları kaldırıldı (14 Aralık 2026).
- Telefonda footer hızlı menüsü yeniden tek sütun (14 Aralık 2026).
- Butonlar küçültüldü: daha alçak, dar iç boşluklu ve yazısı kadar geniş (14 Aralık 2026).
- Buton, boşluk ve metin ölçüleri tasarım kaynaklarına göre yeniden kuruldu; footer menüleri açık; tablolar telefonda satır satır; kaydırma animasyonları eklendi (14 Aralık 2026).
- Sade görünüm: ince başlıklar, küçük butonlar, ana sayfa kartlarında başlık fotoğrafın altında (14 Aralık 2026).
- Ana menüde "Cihazlar" bölümü ve kapı sayfasında Çarpma, Sürgülü, Flap alt sekmeleri; panel metnindeki "•" maddeleri alt alta. Kurulu sitede `php artisan kristal:sections-import` ile aktarılır (14 Aralık 2026).
- Ürünler tek tek listelenir: nemlendirme üniteleri, kontrolörler ve yedek parçalar, soğuk oda kapıları, raf sistemleri ve LED aydınlatma eklendi; kapılar panellerden ayrıldı. Kurulu sitede `php artisan kristal:products-import` ile aktarılır (14 Aralık 2026).
- Liste kartları büyütüldü, başlık fotoğrafın altına alındı; teklif, WhatsApp, iletişim ve harita butonları yenilendi (14 Aralık 2026).
- Fotoğraflı kartların açık gri çerçevesi kaldırıldı; fareyle üzerine gelince turkuaz çerçeve çıkar (11 Aralık 2026).
- Detay butonları tek sırada; müşteri yorumuna profil fotoğrafı; e-posta imzasının yeniden kaydedilme hatası giderildi (11 Aralık 2026).
- Metinler sola hizalandı; tüm ziyaretçi formlarında yeni alan tasarımı (11 Aralık 2026).
- Onaylı telefon, WhatsApp ve e-posta; yüzen WhatsApp düğmesi.
- Ana sayfada teklif formu, müşteri yorumları alanı, iletişim ve Google Haritalar bölümü.
- Teklif bildirimi e-postası, gönderim durumu ve panelden yeniden gönderim.
- Google Places (New) yorum modülü (anahtar girilene kadar kapalı).
- 8 hizmet, 4 ürün ve 4 uygulama sayfası için yeni metinler, SSS, tablo, kaynak ve ilgili içerik bağlantıları.
- SEO alanları, arama ve paylaşım ön izlemesi, SEO denetim ekranı; Organization, WebSite, Service, Product ve FAQPage verileri; güvenlik başlıkları.
- Panelden kaydederken uygulamayla gelen paylaşım görsellerinin silinmesi giderildi.
- Ana sayfada harita footer'a kadar uzanır; altındaki düğmeler ve not kaldırıldı (İletişim sayfasında duruyor).
- Panelde **E-posta İmzası**: giden e-postaların altında düzenlenebilir imza ve banner, webmail için kopyalanabilir imza.
- Migrasyon `2026_12_10_000007`; `kristal:content-import` komutu.
- **Teknik Destek** sayfası (`/destek`) ve panelde **Destek Talepleri**; talep gelince şirkete bildirim, ziyaretçiye onay e-postası.
- Teklif, mesaj ve destek taleplerine panelden **Yanıtla**: yanıt imzalı e-posta ile müşteriye gider ve kayıtta saklanır. Migrasyon `2026_12_11_000008`.
- Slider otomatik değişir ve parmakla kaydırılır.
- Mobilde daha sade görünüm (katlanır alt menü, kompakt blog kartları, kısalan teklif alanı) ve kaydırma/dokunma efektleri.
- Lisans merkezinin ayrıntıları iç `license` nesnesinde gönderdiği yanıt okunuyor; okunamayan yanıtın alan adları günlüğe yazılıyor.
- Panelden müşteri yorumu ekleme ve yorum kaynağı seçimi (panel veya Google).
- Görsellerdeki "temsili" etiketleri kaldırıldı.

## 1.0.0 · Teslimat denetimi

- `15efeb1` ile onaylanan hizmet kartı ölçüleri, ince ikon çizgisi, üst orta hizalama ve iki yüzeydeki vurgu tasarım şartnamesine işlendi.
- Üretim canonical alan adı, konuya özgü meta açıklamaları, başlık hiyerarşisi ve JSON-LD breadcrumb düzenlendi. İçerik bekleyen boş kategori ve listeler dizine kapatıldı.
- Eski sitede dizinlenmiş üç adres için mevcut eşdeğer sayfalara 301 kuralları hazırlandı.
- Sürüm adı sabit cPanel ZIP'i, Türkçe kurulum ve yönetim belgeleri eklendi.
- NetVera ürün kaydı için önerilen kod ve API beklentileri teslimat belgesinde kaydedildi.

## 1.0.0 öncesi

- Laravel ve Filament yönetim paneli, çoklu dil, marka ayarları, NetVera istemcisi, izinli ölçüm ve statik GitHub Pages ön izlemesi hazırlandı.
- Kutu kutu görünüm kaldırıldı: sayfalar tek akış halinde, formlar, sorular, tablolar ve blog kartları çerçevesiz.
- İletişim sayfasındaki teknik destek cümlesinin sütunlara bölünmesi giderildi.
- Telefonda İletişim ve Konum bölümü ortalandı, satır araları sıkılaştırıldı, harita kenardan kenara yapıldı; harita görünürken yüzen WhatsApp düğmesi gizlenir.
- Telefonda İletişim ve Konum bölümündeki telefon, WhatsApp, e-posta ve İletişim bağlantıları yan yana dört ikonlu düğme oldu.
- İletişim kanalları site genelinde numarasız, eşit boyda yan yana dört butondur: Telefon, WhatsApp, E-posta ve İletişim (İletişim sayfasında Konum).
- Ana sayfada (yalnız burada) yazılar ve butonlar ortalı, simetrik dizildi; teklif formundaki ayrıntılı form açıklaması butonun üstüne alındı.
