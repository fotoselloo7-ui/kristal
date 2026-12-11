# Çalışma günlüğü

## 10 Aralık 2026

### Başlangıç
- `origin/main` (1274bdd) yerele ileri sarıldı. Yerel değişiklik yoktu; izlenmeyen `kristal/` alt klasörü eski bir klondur, dokunulmadı.
- Yedek: `storage/app/private/backups/kristal-20261210-081659-fwtukw1a.sql` ve `kristal-media-20261210-081700-k8qj6vwh.zip`.
- Mevcut `tests/smoke.php` ve `tests/blog.php` değişiklikten önce geçti.

### İletişim, teklif, e-posta, harita, yorum
- Onaylı telefon, WhatsApp ve e-posta başlangıç verisine ve migrasyona eklendi. Panelde değiştirilen değerler korunur.
- Ana sayfaya yorum, teklif formu ve konum bölümleri eklendi. Eski teklif bandı (`cta`) form ile birleştirildi; kayıt silinmedi, taslağa alındı.
- Bildirimler HTML + düz metin; From şirket adresi, Reply-To ziyaretçi. Durum kayda yazılır, panelden yeniden gönderilir.
- Google yorumları Places API (New) ile istek anında alınır, saklanmaz. Anahtar yalnız `.env` içindedir.
- Karar: harita iframe'i `loading="lazy"` ile doğrudan yüklenir, altında gizlilik notu vardır.
- `tests/channels.php` eklendi ve geçti.

### Sayfa içerikleri ve SEO
- 8 hizmet, 4 ürün ve 4 uygulama için ayrı metinler `database/seeders/kristal-pages/` altında. `php artisan kristal:content-import` yalnız başlangıç metni değişmemiş kayıtları günceller.
- Hizmetler yaklaşık 700–1.100, ürünler 620–720 görünür kelime. İstenen 1.200–1.600 / 900–1.500 aralığının altında; dolgu yapılmadı. Başlık ve tablo hariç sayımda 600–970 / 520–580 (SEO raporundaki değerler).
- MEB bakım PDF kaynağı 404 verdiği için kaldırıldı.
- Google TR aramasında dört sorgu okundu, beşincide reCAPTCHA çıktı; aşılmadı.

### Tarayıcı denetimi ve düzeltmeler
- 43 sayfa × 8 genişlik tarandı, sorun yok. Yönetim ekranları geçici SQLite kopyasında ve yalnız orada geçerli test hesabıyla denetlendi; kullanıcının veritabanı ve hesabı kullanılmadı.
- Düzeltildi: panel kaydında `og_image` silinmesi; hizmet sayfasında yazı tipi kaynaklı kayma; hizmet sayfası yerleşimi; başlık ve açıklama uzunlukları; yorum ekranı durum listesi.
- `deploy/install.sql` yeni talep sütunları ve migrasyon kaydıyla elle güncellendi (yerel DB kullanıcısı geçici veritabanı açamıyor; sütunlar yerel tabloyla karşılaştırıldı).
- Üç test dosyası geçti.

### Yayın hazırlığı
- `kristalgroups.com` DNS `SERVFAIL`; RDAP kaydı etkin, ad sunucusu sorguyu reddediyor. Hiçbir DNS kaydı değiştirilmedi.
- Hosting oturumu verilmediği için staging ve canlı işlem yapılmadı.

### DNS düzeltmesi (kullanıcının açtığı oturumlarla)
- Neden: `kristalgroups.com` hosting paketine tanımlı değildi, bu yüzden DNS bölgesi yoktu.
- cPanel'den ekleme sağlayıcı politikasıyla reddedildi; kullanıcı onayıyla TürkTicaret müşteri panelinden eklendi (belge kökü `kristalgroups.com/public`).
- Sonrasında A, MX ve SPF kayıtları genel DNS sunucularından okundu; HTTPS geçerli sertifikayla 404 döndü.
- Diğer alan adlarına ve posta kutularına dokunulmadı. Uygulama yüklenmedi.

### Yayın öncesi istekler
- Görsellerdeki "temsili" etiketleri ve paneldeki ilgili anahtar kaldırıldı.
- Uydurma yorum eklenmedi (tüketiciyi yanıltır). Panelden gerçek müşteri yorumu girme ve Google ile kaynak seçme eklendi; yorum bölümü başlığı tarafsız yapıldı.
- Testler: `smoke`, `blog`, `channels` geçti.

### Sunucuya yükleme
- Paket dört parça olarak yüklendi, özetleri doğrulandı, belge kökü dışında açıldı. Özgün `.htaccess` `.hosting-original/` içinde saklandı.
- Parolalar için `deploy/server-setup.sh` eklendi; yerelde sahte `uapi`/`crontab` ile iki kez koşturuldu. Sunucuda ilk soruda bekliyor.
- Lisans etkinleşene kadar ziyaretçi sayfaları kapalı kalır; kontrol atlatılmadı.

- Kullanıcının isteğiyle betik yürütüldü: `intl` eklendi, veritabanı (parola sunucuda üretildi), `.env`, tablolar ve 10 taslak yazı hazır. `/admin/login` 200, ziyaretçi sayfaları lisans olmadığı için 503, HTTP → HTTPS 301.

- Yönetici hesabı, hesap sahibinin parolayı kendisinin yazdığı tek kullanımlık geçici sayfayla oluşturuldu; sayfalar silindi (404). Cron eklendi, artık kalan kurulum süreci durduruldu.
- İlk etkinleştirmede merkez başarılı saydığı hâlde site yanıtı okuyamadı; `NetveraClient` düzeltildi, sunucuya yazıldı (eski dosya `.hosting-original/NetveraClient.php`). `tests/smoke.php` geçti.
- Lisans doğrulandı; site yayında. Tarama: 32 sitemap sayfası, 19 diğer bağlantı, 47 dosya 200; gizli yollar 403/404; masaüstü ve 375 px görünüm kontrol edildi.
- `info@kristalgroups.com` açıldı, SMTP panelden kuruldu (parolaları hesap sahibi girdi). Canlı formdan deneme teklifi KG-I29OB0CA gönderildi; bildirim durumu "E-posta gönderildi".
- E-posta imzası ve banner modülü (`80bda86`) canlıya yazıldı (önceki dosyalar `.hosting-original/mail-old/`). `tests/channels.php`, `smoke.php`, `blog.php` geçti; örnek ileti 700 ve 375 px genişlikte kontrol edildi; canlı SMTP testi sunucuya teslim edildi. Posta istemcilerinde (Outlook, Gmail) görünüm ayrıca denenmedi.

## 11 Aralık 2026

- Ziyaretçiye "talebiniz alındı" onayı sunucudan açıldı (diğer SMTP ayarları değişmedi).
- `/destek` formu, Destek Talepleri listesi ve tüm taleplere panelden yanıt eklendi (`a83c1d3`). `smoke`, `blog`, `channels` geçti; sayfa yerelde 1366 ve 375 px genişlikte kontrol edildi.
- Canlıya yazıldı: 27 dosya eski sürümle karşılaştırıldı, veritabanı yedeği alındı, `2026_12_11_000008` çalıştı (önceki dosyalar `.hosting-original/support-*/backup/`).
- Canlıda `/destek` ve temel sayfalar 200; site haritası ve alt menü bağlantısı var. Canlıda destek talebi gönderilmedi, panel ekranı oturum kapalı olduğu için görülmedi.
- Slider otomatik geçiş ve sade mobil görünüm (`e373bbb`) canlıya yazıldı (önceki dosyalar `.hosting-original/ui-*/backup/`). Veritabanı yedeğinden sonra 10 blog yazısı kullanıcının isteğiyle yayına açıldı.
- Blog görselleri canlıda 404 veriyordu: `storage/app/public` 750 idi. 755 yapıldı (`private` 700 kaldı), paketleyici düzeltildi. Ana sayfa ve blog listesindeki 20 görsel 200.
- Kutusuz, kesintisiz sayfa akışı uygulandı (site.css, subpages.css); smoke/channels/blog testleri geçti, 19 sayfa 5 genişlikte taşma/sıkışma/kırık görsel taramasından sorunsuz geçti.
- Canlıya alındı (8e81776): yedek .hosting-original/flow-*/ altında; canlıda aynı sayfa taraması sorunsuz. Gerçek telefonda denenmedi.
- Ortalı ana sayfa denemesi geri alındı, metinler sola hizalandı, form alanları yenilendi; smoke/channels/blog geçti, 19 sayfa 5 genişlikte tarama sorunsuz.
- Tek sıra butonlar ve yorum fotoğraf alanı eklendi; imzada yüklü banner ikinci kayıtta reddediliyordu, düzeltildi ve teste bağlandı. smoke/channels/blog geçti.
- Kart köşelerinde kesik görünen 1 px açık gri çerçeve saydam yapıldı; smoke/channels/blog geçti.
