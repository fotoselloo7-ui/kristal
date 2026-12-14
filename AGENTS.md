# NetVera — Codex zorunlu geliştirme kuralları
Önce PROJECT.md ve design/IMPLEMENTATION.md dosyalarını oku. Ardından design/logo-approved.png ve design/homepage-reference.png dosyalarını görüntü olarak incele. Eksiklerse tasarımı varsayma veya yeniden üretme; dosyaları eklemesini iste.
Bu iki görsel 7 Aralık 2026 tarihinde kullanıcı tarafından kesin referans olarak seçilmiştir. Logo yeniden çizilmez, fontu, daireli K amblemi, altın detayları ve oranları değiştirilmez; kar tanesi/dişli amblem kullanılmaz. Ana sayfa referansındaki eski kar tanesi logosunun yerine onaylı logo kullanılır. Referansın kompozisyonu, renkleri, fotoğraf yaklaşımı ve bölüm sırası korunur. Tek ekran görüntüsünü web sitesi diye kullanma; gerçek responsive HTML/Blade/CSS bileşenlerini oluştur.
Mevcut PHP/Laravel/Filament ve GitHub Pages mimarisini koru. Gerçek bilgi uydurma. Public repoya sır veya müşteri verisi ekleme. Kapsam dışı değişiklik yok. Her özellikte validasyon, yetki ve test. Ağır SPA ve gereksiz paket ekleme. İşlevi bitmeden tamamlandı deme. Müşteri ön izlemesini docs/ altında güncel tut; göreli asset yollarını ve GitHub Pages /kristal/ alt yolunu test et. Küçük anlamlı commitler kullan.

Blog içeriği, SEO alanları, kaynak denetimi ve görsel standartları için [design/CONTENT-STANDARDS.md](design/CONTENT-STANDARDS.md) dosyasını uygula.

Yönetim paneli revizyonlarında [design/ADMIN-DESIGN.md](design/ADMIN-DESIGN.md) ve [design/admin-reference.png](design/admin-reference.png) bağlayıcıdır. Paneli gerçek Laravel oturumunda doğrula; ziyaretçi stilini ve statik ön izlemeyi ayrı tut.

## Ziyaretçi sitesi tipografisi

- Tüm sayfalarda ve ekran genişliklerinde ortak CSS, her metin bileşeninin mevcut satır yüksekliğini kendi yazı boyutu ve oranı üzerinden hesaplar ve 1 px ekler. Artışı iç içe metinlerde tekrar uygulama.
- Yazı tipi, boyutu, kalınlığı ve harf aralığı ile ikonları ve yerleşimi koru. Buton metinleri tek satırda kalır.
- Kuralı yalnız ziyaretçi sitesinde uygula. PHP sitesi ve GitHub Pages ön izlemesindeki stilleri eşitle.

## Mobil tasarım

- Slider içeriğini üstten hizala. İçerik üst boşluğunu yaklaşık 20–25 px tut.
- İçeriğe göre yükseklik kullan ve gereksiz dikey boşlukları kaldır.
- Bilgilendirme ve teklif kartlarında başlık, açıklama ve buton hizalarını tutarlı yap.
- Buton metinlerini tek satırda tut.
- Mobil footer'ı tam genişlikte tek kolon olarak düzenle.
- Gerektiğinde kart butonlarını sağ alt köşeye hizala.
- Ana ve alt sayfalarda bölüm sonu butonlarını tüm genişliklerde ortala ve buton satırının üstüne ve altına 4 px boşluk ekle. Kart dizilerinden sonraki butonların üst boşluğunu bölüm alt boşluğuyla eşitle. Header, slider, kart içi ok ve form kontrolleri kendi hizalarını kullanır.
- Dar ekranlar için içeriğe uygun ayrı yerleşim kur. Onaylı masaüstü yerleşimini koru.

## Hizmet kartları (8 Aralık 2026 kullanıcı onayı)
- Ana sayfadaki Hizmet Alanlarımız kartlarında mevcut SVG ikonlar görselin üst iç kenarında yatay ortalanmış beyaz daire içinde siyah olarak gösterilir. Daireler eşit boyutlu ve responsive olmalıdır; başlık ve ok alt konumlarında kalır.
- `15efeb1` ile onaylanan küçük beyaz daire, ince stroke ve üst orta hizalamayı koru. Daire kenarındaki hafif marka rengi ışığı, hover ve klavye odağında kart çerçevesiyle birlikte güçlenir. Kart ölçüsü ve içerik yerleşimi korunur. Dokunmatik ekranlarda kalıcı hover efekti kullanılmaz.
- Bu değişiklik yalnız ana sayfa hizmet kartlarına uygulanır; ürünler, referanslar ve diğer sayfalar korunur. PHP ve statik ön izleme CSS dosyaları eşleşir.

## Uygulama hissi veren ziyaretçi gezinmesi (9 Aralık 2026)
- Onaylı ana sayfa bölüm sırası, görseller, kartlar, tipografi ve masaüstü gridleri korunur. Header kaydırma sırasında üstte kalır; mobilde 799 px ve altında mevcut menüye ek olarak Ana Sayfa, Hizmetler, Ürünler, Blog ve Teklif Al alt sekmeleri görünür. Yalnız mevcut ve dilde yayımlanan bağlantılar kullanılır; blog yoksa sekme gizlenir.
- Aktif sekme marka vurgu rengiyle işaretlenir. Alt çubuk için güvenli alan ve footer boşluğu ayrılır. Çerez bildirimi çubuğun üstünde kalır, form alanı odaklandığında çubuk gizlenir. Mevcut menü ve bağlantılar JavaScript kapalıyken çalışmaya devam eder. PWA veya çevrimdışı destek iddiası yoktur.
- Mobil dokunma hedefleri ve bölüm sonu butonları okunabilir olmalı. PHP ve GitHub Pages ortak CSS/JS dosyaları eşleşir. Admin teması ve iş kuralları bu değişiklikten bağımsızdır.

## Ziyaretçi detayları ve mobil gezinme (10 Aralık 2026)
- Ana sayfa blog kartlarında makale özeti gösterilmez; kategori, tarih, başlık, kapak ve devam bağlantısı korunur. Blog liste ve ilgili yazı kartlarında özetler kalır.
- Mobil alt menü kenarlardan boşluklu, yuvarlatılmış dock olarak görünür; eşit ikon yuvaları, aktif sekme ve teklif vurgusu, güvenli alan, form ve çerez davranışı korunur.
- Blog detaylarında başlık/kapak vitrini, okunabilir makale paneli, içindekiler, tablo ve SSS tasarımı kullanılır. İçerik ve SEO verileri değiştirilmez. Ürün detayları ayrı ürün vitrini, teklif ve ürün listesi bağlantıları, mevcut teknik bilgiler ve ilgili ürünler içerir. Eksik teknik değerler uydurulmaz; boş bölümler gösterilmez. Dar ekranlar tek kolona döner. PHP ve statik ön izleme ortak varlıkları eşit tutulur. Diğer sayfalar ve admin paneli korunur.

## Kesintisiz sayfa akışı (11 Aralık 2026 kullanıcı isteği)
- Ziyaretçi sitesinde metin bölümleri, formlar, soru listeleri, tablolar ve kapanış çağrıları kutu/çerçeve içine alınmaz; sayfa tek akış olarak ince ayraçlar ve boşlukla bölünür. Bu kural, yukarıdaki "okunabilir makale paneli" ve kart biçimli blog listesi tariflerinin yerine geçer.
- Renkler, yazı tipleri, logo, bölüm sırası ve fotoğraflı hizmet/ürün/uygulama kartları korunur. PHP ve statik ön izleme stilleri eşleşir.

## Metin hizası ve form alanları (11 Aralık 2026 kullanıcı isteği)
- Ziyaretçi sitesinde başlık, alt başlık ve metinler mobil ve masaüstünde sola hizalıdır; ortalama yalnız buton satırlarında ve ikonlu karolarda kullanılır.
- Form alanları ikincil (turkuaz) renk çerçeveli, yuvarlatılmış ve odakta belirgindir; tüm ziyaretçi formları aynı stili kullanır.

## Ürün listesi ve teklif butonları (14 Aralık 2026 kullanıcı ve müşteri isteği)
- Ürünler ayrı ayrı listelenir: cihazlar "Soğutma Ekipmanları", panel, kapı, raf ve aydınlatma "Soğuk Oda Bileşenleri" kategorisindedir. Soğuk oda panelleri ile kapıları ayrı sayfadır.
- Liste ve ilgili içerik kartlarında başlık fotoğrafın üzerine binmez, altında durur; masaüstünde 3, tablette 2, telefonda 1 sütun. Ana sayfa kompozisyonu değişmez.
- Sayfa sonundaki teklif çağrısında 800 px ve üstünde metin solda, butonlar sağdadır; dar ekranda butonlar tek sırada tam genişliktir. Bu, bölüm sonu buton ortalama kuralının bu çağrıya özel istisnasıdır.
- Müşteri isteği: ana menüde "Cihazlar" ve "Ürünler" ayrı bölümlerdir ("Ayrı menü bölümü" işaretli ürün kategorisi). Kapı tipleri (Çarpma, Sürgülü, Flap) kapı sayfasının alt sekmeleridir; panelde "Üst ürün" alanıyla yeni alt sekme eklenebilir.
- Panel metinlerindeki "•" maddeleri sayfada alt alta liste olarak, tek satır sonları olduğu gibi gösterilir.

## Sade görünüm (14 Aralık 2026 kullanıcı isteği)
- Yazı kalınlığı en fazla 600; menü, açıklama ve küçük etiketler 400.
- Butonlar kompakttır: 36 px (mobil 38 px) yükseklik, yanlarda 13–18 px iç boşluk, 13 px yazı; yazısı kadar yer kaplar, satırı doldurmaz (form gönder butonu 42 px). Dar ekranda sığmazsa alt satıra geçer.
- Telefonda bölüm boşluğu 44 px'ten az olmaz; metinler 14 px civarındadır. Ürün şeridinde kart içi ok yoktur; telefonda yan oklar yerine sonraki kartın ucu görünür.
- Footer menüleri her zaman açıktır; telefonda her liste tek sütunda, alt alta durur. Tablolar dar telefonda satır satır okunur.
- Telefonda (799 px ve altı) harita Google çerçevesi yerine OpenStreetMap sokak görüntüsüdür; dokununca Google Haritalar açılır, atıf yazısı kaldırılmaz. Geniş ekranda Google haritası kalır.
- En alt satırda site haritası bağlantısı yoktur; yerinde panelden ("Footer (Alt Bölüm)") değiştirilen imza metni ve bağlantısı durur.
- Telefonda menü düğmesi sosyal ikonla aynı boyda (30 px) ve oval köşelidir, açılışı animasyonludur. Ana sayfa hizmet kartları telefonda yan yana ikidir (tek sütuna alınmaz); her başlık aynı satır sayısında (iki satır) olur, yazı yalnız üçüncü satıra taşmayacak kadar küçülür.
- Telefonda üst şeritte telefon numarası solda, e-posta adresi sağa hizalı görünür.
- Telefonda "Bu sayfada" listesi yuvarlak etiketler değil, alt alta eşit satırlardır (ince ayraçlı).
- Sosyal medya hesapları panelde "Sosyal Medya" sayfasından girilir; yalnız doldurulanlar footerda yan yana ikon, telefonda menü düğmesinin yanında küçük (30 px) ikon olarak görünür.
- Hareket: fotoğraflar açılarak belirir ve üzerine gelince çerçeve içinde yakınlaşır, başlık kelimeleri yükselir, hizmet kartlarında sıra numarası gösterilmez, hizmet adları kayan şerittir. Hareket azaltma tercihinde kapalıdır; uydurma sayaç eklenmez.
- Ana sayfa dahil fotoğraflı kartlarda başlık fotoğrafın altındadır. Hizmet kartlarında ikon dairesi görselin üstünde kalır; hover ve odak çerçevesi görsele uygulanır. Bu madde, önceki kart içi başlık tarifinin yerine geçer.


## Diller (14 Aralık 2026 kullanıcı isteği)
- Ziyaretçi sitesi Türkçe, İngilizce, Almanca, Rusça ve Arapça yayımlanır; her dilin kendi adresi vardır (/en, /de, /ru, /ar). Arapça sağdan sola yerleşir, numaralar soldan sağa okunur.
- Çeviriler `database/seeders/kristal-i18n` altındadır ve `php artisan kristal:translate --enable` ile yalnız eksik kayıtlar eklenir; panelde düzenlenen metin değiştirilmez. Panelde Türkçe metin değişince diğer diller kendiliğinden güncellenmez.
