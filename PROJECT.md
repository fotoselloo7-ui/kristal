# KRİSTAL GROUP — Proje anayasası
## Amaç
Tam yönetilebilir, hızlı, özgün ve responsive kurumsal site. NetVera Corporate CMS yeniden kullanılabilir çekirdeği; müşteriye özgü tema. E-ticaret veya ağır SPA yok.

## Tasarım (onaylı referans)
7 Aralık 2026'da seçilen koyu endüstriyel ana sayfa: üst iletişim barı, logo ve menü; tam genişlikte kompresör görselli slider (sol metin, sağ fotoğraf); 4 avantaj; 8 görselli hizmet kartı 4x2; sol bina fotoğrafı ve sağ kurumsal metin; 4 ürün kartı; 4 uygulama/referans kartı; turkuaz teklif CTA; çok kolonlu footer. Bu sıra ve görsel dil korunur. Renkler #081521 #102737 #18394D #00CDEB #F3F7FA. Poppins, Lucide SVG; sabit tek satırlı butonlar, tutarlı kartlar, mobil taşma yok. Son onaylı iki kaynak design/logo-approved.png ve design/homepage-reference.png olarak saklanır; detaylar design/IMPLEMENTATION.md dosyasında. Dosyalar henüz yoksa referans paketi eklenmeden tasarım geliştirilmez. Fotoğraflar doğrulanmadan gerçek tesis veya referans diye sunulmaz.
## Marka
Kartvizitteki orijinal daire içindeki K, serif KRİSTAL GROUP® ve altın taç detayı korunur. Firma unvanı içerik alanlarında Soğutma Proje Taahhüt LTD. ŞTİ. olarak korunur. Son onaylı logo görseli gümüş/altın, turkuaz dalgalı koyu zemindir; logo görseline yeni alt satır veya kar tanesi/dişli eklenmez. Tasarım maketindeki kar tanesi yerine bu onaylı logo kullanılır. Onaylı iletişim (10 Aralık 2026): telefon ve WhatsApp 0541 225 10 07, e-posta info@kristalgroups.com. Eski kartvizit numaraları ziyaretçi alanlarında kullanılmaz. Domain: kristalgroups.com. Adres, proje sayısı, sertifika ve deneyim iddiaları onaylanmadan yayınlanmaz.
## Mimari
PHP 8.3+ (8.4 önerilir), Laravel 13, Filament 5, MySQL/MariaDB, Blade, hafif CSS/JS. cPanel dağıtımında web root public/. Üretim Composer bağımlılıkları, derlenmiş varlıklar, tek SQL ve .env.example ZIP paketiyle teslim edilebilir. Node runtime gerekmiyor. NetVera istemcisinin üretim aktivasyonu merkezde onaylanan ürün koduna bağlıdır.
## Sayfalar
Ana sayfa; kurumsal (hakkımızda, vizyon/misyon, kalite, belgeler); hizmet kategori ve detay; ürün kategori ve detay; uygulama alanları; projeler; referanslar; blog; e-katalog; iletişim; teklif; yasal sayfalar.
## Admin
Ana sayfa bölüm sıralama/görünürlük; slider; avantajlar; sayfalar; hizmetler; ürünler ve teknik tablolar; projeler ve referanslar; blog; medya; menüler; diller; ayarlar; teklifler/mesajlar; kullanıcı/roller; SEO ve yönlendirme; yedekleme; işlem kayıtları. Her içerikte başlık, açıklama, slug, kapak, galeri, video/PDF, ilişkili içerik, SSS, SEO, taslak/yayın, sıra ve ön izleme. Tasarım sabit bileşenler üzerinden yönetilir; serbest HTML builder yok.
## İş kuralları
Teklif kaydedilir, SMTP ile bildirilir, panelde durumu takip edilir. Telegram opsiyonel. Telefon/WhatsApp doğrudan bağlantı. Spam koruması, CSRF, yetki, validasyon, güvenli yükleme ve TOTP. Türkçe varsayılandır. İngilizce, Rusça ve Almanca yönetimden yayımlanabilir ve yeni ISO dilleri eklenebilir. Yalnız onaylanan içerik ve tamamlanan çeviriler yayımlanır.
## SEO / performans
Tek H1, semantik SSR, canonical, sitemap, robots, hreflang, 301, JSON-LD sayfa türüne göre, OG 1200x630, kapak 1280x720 WebP, ALT, lazy loading (hero hariç), yerel fontlar, analytics/Ads consent. Eski URL envanteri ve 301 eşlemesi. İçerik gerektirdiğinde 4–8 H2 ve kapsamlı özgün anlatım; cannibalization yok. Lighthouse mobil 95+ ve SEO 100 hedef; LCP <=2.5s, INP <=200ms, CLS <=0.1 hedef. Ölçülmeden gerçekleşti denmez.
## Kabul
320–1920px test, tüm formlar/CRUD/roller, güvenlik, gerçek içerik onayı, cPanel kurulumu, yedekten dönüş, SEO doğrulama, performans ölçümü. GitHub Pages yalnız statik müşteri demosu; canlı admin ayrı PHP sunucusunda. Repo public; özel veri asla eklenmez.
## Durum
Onaylı ana sayfa, alt sayfalar ve Filament içerik yönetimi uygulandı. Statik müşteri ön izlemesi Blade şablonlarından üretilir. Testler design/VERIFICATION.md dosyasında kayıtlıdır. Üretim için onaylı kurumsal içerik ve çeviriler, gerçek SMTP ve cPanel doğrulaması, lisans merkezi ürün kodu ve gerçek lisans testi beklenmektedir.
