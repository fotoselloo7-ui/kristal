# KRİSTAL GROUP — Görsel uygulama şartnamesi
## Bağlayıcı kaynaklar
- logo-approved.png (2048 × 682): onaylı gümüş/altın serif KRİSTAL GROUP®; daireli K, taç ve turkuaz dalgalı koyu zemin. Orijinal dosya SHA-256: 5aabda6b2698ca03b57297037f5e39903951133be2f3ee1bc216e90ec210c6c0
- homepage-reference.png (841 × 1870): seçilen koyu endüstriyel ana sayfa. Orijinal dosya SHA-256: 3d15b1f4313a5e62bc068e4bb2f5282b91286355ea5cddb12281c1888093f6cf
Dosyaları değiştirmeden sakla; bunlar referans, webde optimizasyon için türevleri ayrı dosyaya yaz. Dosyalar eksikse kullanıcıdan referans paketini eklemesini iste.
## Öncelik
Kullanıcının son onayladığı logo, ana sayfa maketindeki kar tanesi logonun yerine geçer. Maketteki kurgusal bina logosu/iletişim bilgileri gerçek kabul edilmez. Onaylı telefon ve WhatsApp 0541 225 10 07, e-posta info@kristalgroups.com; domain kristalgroups.com. İletişim bilgileri yalnız Site Ayarları üzerinden yönetilir. Onaysız adres, sertifika, deneyim ve proje sayısını yayınlama.
## Uygulama hedefi
Referansa azami görsel sadakat: yakın ekran genişliğinde blok yükseklikleri, boşluklar, oranlar, çizgiler, degrade ve renkler ölçülerek uygulanır. Pixel-perfect hedefi görsel karşılaştırma ile doğrulanır; doğrulanmadan %100 denmez.
- Üst bar ve yatay menü; logo orijinal oranıyla, kar tanesi yok. Header için onaylı PNG'den yalnız boş dış alan kırpılabilir; işaret ve kelime biçimi asla değişmez. Şeffaf türev gerekirse logo pikselleri korunur; dalga efektinin kaldırılması için onay alınır. Footer aynı logo. Favicon için yalnız mevcut K ambleminden kırpılmış türev.
- Hero: karanlık endüstriyel makine fotoğrafı tam genişlik, solda beyaz/turkuaz iki satır başlık, açıklama ve iki tek satır buton, altta üç slider göstergesi. Hero görseli ayrı dosya, metin gerçek HTML.
- Dört eşit avantaj, turkuaz çizgi ikonlar, ayraçlar, ince bölüm sınırları.
- Hizmetler: ortalı başlık ve açıklama, masaüstünde 4x2 fotoğraflı kart, alt kısımda koyu gradyan, ikon/başlık/ok; eşit ölçüler.
- Kurumsal: solda tesis görseli, turkuaz diyagonal sınır, sağda metin ve üç avantaj; referanstaki deneyim alanının yeri korunur ancak gerçek sayı onayla yayınlanır.
- Ürünler: ortalı başlık, dört eşit görselli kart, ok navigasyonu ve tüm ürünler butonu.
- Uygulamalar/referanslar: dört görselli kart, tüm referanslar butonu.
- Teklif şeridi: turkuaz vurgulu koyu endüstriyel zemin, sol metin ve altında ortalanmış tek satır CTA.
- Footer: masaüstünde marka, hızlı menü, hizmetler ve iletişim için dört kolon. Telif ve yasal bağlantılar alt bantta yer alır.
## Tasarım sistemi
Önerilen palet: #081521, #102737, #18394D, #00CDEB, #F3F7FA. Referanstan örneklenerek tonlar ince ayarlanabilir. Poppins ve Lucide SVG, sabit kart/CTA ölçüleri, tutarlı aralıklar. Düşük kontrastlı metin kullanma. Desktop 4 kolon; tablet 2; mobil 1 veya 2 (okunabilirliğe göre), 320px taşma yok. Menü mobilde gerçek çalışır. Fotoğraflar ayrı WebP, hero öncelikli; geri kalan lazy-load. Referans maketini komple sayfaya resim olarak koyma. Sahte tesis ve proje görsellerini temsili olarak işaretle veya firma onaylı gerçek fotoğrafları kullan; fotoğraf eksikliğini gizleme.
## Mobil yerleşim

- Slider metni ve butonları tek grup olarak üstten hizalanır. Üst iç boşluk 20–25 px civarında tutulur. Slaytın yüksekliğini içeriği belirler ve göstergeler butonların yakınında yer alır. Görselle metin arasındaki kontrast korunur ve mobilde küçük başlığın solunda çizgi kullanılmaz.
- Bilgilendirme ve teklif kartlarında başlık, açıklama ve buton arasında tutarlı aralıklar kullanılır. Teklif alanında dengeli iç kenar boşlukları, okunabilir metin, dağ görseli ve koyu turkuaz palet korunur. Mobilde eğik çizgi kaldırılır.
- Buton etiketleri tek satırdır. Bölüm sonu aksiyonları tüm ekran genişliklerinde ortalanır ve buton satırının üstünde ve altında 4 px iç boşluk bulunur. Kart dizilerinin altındaki butonlar için bölüm içeriğine ve alt kenarına eşit mesafe kullanılır. Slider, header, kart içi oklar ve form gönderme düğmeleri kendi yerleşimlerini kullanır.
- Mobil footer, logo ve firma açıklaması, Hızlı Menü, Hizmet Alanlarımız, İletişim Bilgileri, telif ve yasal bağlantılar sırasıyla tek kolon olarak akar. Bölümler tam genişlikte ve aynı sol hizada açılır. İnce, düşük kontrastlı ayırıcılar, okunabilir başlıklar ve dokunmaya uygun bağlantılar kullanılır.
- Mobil düzen içerik akışına göre kurulur. Gereksiz dikey boşluklar giderilir ve onaylı masaüstü yerleşimi korunur.

## Teknik görev
1. Mevcut şematik ana sayfayı referansa uygun gerçek bileşenlerle değiştir; mevcut Laravel/Filament altyapısını bozma.
2. Ortak CSS ve JS; Blade şablonu ile docs/index.html ön izlemesi aynı görsel kaynaktan türesin. GitHub Pages için docs/ altında tüm gerekli assetler ve göreli URL'ler; PHP veya gizli veriler yok.
3. Slider, menü ve diğer kontroller çalışır. Admin kaynakları ile başlık, açıklama, görsel, kart, CTA, sıra ve görünürlük veritabanından yönetilir; tasarım sabit bileşenlerde kalır. PROJECT.md kapsamının geri kalanını tamamla.
4. 841px referans genişliğinde tam sayfa ekran görüntüsü ve 1440/1920/768/390/320px kontrolleri al. Referansla yan yana karşılaştır ve farkları gider; değişiklik ve test raporu ver. PHP runtime yoksa engeli açıkça belirt. Müşteriye ön izleme gönderilmeden gerçek içerik ve görseller onaylanır.

## Ziyaretçi sitesi tipografisi

- Ana ve alt sayfalarda başlık, açıklama, paragraf, kart, menü, buton ve footer metinlerinin satır yüksekliği tüm ekran genişliklerinde mevcut değerinden 1 px fazladır.
- Ortak CSS, bileşenin satır yüksekliği oranını kendi yazı boyutuyla çarpar ve 1 px artışı bir kez ekler. Alt öğeler satır yüksekliği oranını devralır.
- Yazı tipi, boyutu, kalınlığı, harf aralığı, ikonlar ve yerleşim korunur. Buton metinleri tek satırda kalır. PHP sitesi ve GitHub Pages ön izlemesi aynı stilleri kullanır.

## Sabitlenen hizmet kartları
- Kullanıcı onaylı temel sürüm `15efeb1`. Ana sayfadaki Hizmet Alanlarımız kartlarında siyah SVG ikonları, görselin üst iç kenarında yatay ortalanan beyaz daire içinde görünür. Daireler `clamp(30px, 3.5vw, 50px)` çapındadır ve ikonların stroke kalınlığı `1.5` değerindedir.
- Normal durumda daire kenarında yönetilebilir marka vurgu renginde (`--cyan`, varsayılan turkuaz) hafif ışık vardır. Fare ile üzerine gelindiğinde kartın dış çerçevesiyle daire kenarı birlikte parlar. Aynı vurgu klavye odağında da görünür. Dokunmatik ekranda kalıcı hover uygulanmaz ve azaltılmış hareket tercihinde geçiş kapatılır.
- Kart ve görsel ölçüsü ile başlık ve ok yerleşimi onaylı düzende kalır. Ana sayfa, alt sayfalar, logo ve mobil düzenler kullanıcı onayıyla değiştirilebilir.
- Bu değişiklik yalnız ana sayfa hizmet kartlarına uygulanır; ürünler, referanslar ve diğer sayfalar korunur. PHP ve statik ön izleme CSS dosyaları eşleşir.

## Uygulama hissi veren ziyaretçi gezinmesi (9 Aralık 2026)
- Onaylı ana sayfa bölüm sırası, görseller, kartlar, tipografi ve masaüstü gridleri korunur. Header kaydırma sırasında üstte kalır; mobilde 799 px ve altında mevcut menüye ek olarak Ana Sayfa, Hizmetler, Ürünler, Blog ve Teklif Al alt sekmeleri görünür. Yalnız mevcut ve dilde yayımlanan bağlantılar kullanılır; blog yoksa sekme gizlenir.
- Aktif sekme marka vurgu rengiyle işaretlenir. Alt çubuk için güvenli alan ve footer boşluğu ayrılır. Çerez bildirimi çubuğun üstünde kalır, form alanı odaklandığında çubuk gizlenir. Mevcut menü ve bağlantılar JavaScript kapalıyken çalışmaya devam eder. PWA veya çevrimdışı destek iddiası yoktur.
- Mobil dokunma hedefleri ve bölüm sonu butonları okunabilir olmalı. PHP ve GitHub Pages ortak CSS/JS dosyaları eşleşir. Admin teması ve iş kuralları bu değişiklikten bağımsızdır.

## 10 Aralık 2026 – detay sayfaları ve mobil gezinme
- Ana sayfa blog kartlarında özet yoktur; kategori, tarih, başlık, kapak ve devam bağlantısı korunur. Blog liste ve ilgili yazı kartlarında özet kalır.
- Mobil alt menü kenarlardan boşluklu yuvarlatılmış dock, eşit ikon yuvaları, aktif sekme, teklif vurgusu ve güvenli alan kullanır. Form odaklanması ve çerez bildirimi önceki davranışı korur.
- Blog detaylarında başlık/kapak vitrini, okunabilir makale paneli, içindekiler, tablo ve SSS tasarımı bulunur. İçerik ve SEO verileri korunur. Ürün detayları ayrı ürün vitrini, teklif ve ürün listesi bağlantıları, mevcut teknik bilgiler ve ilgili ürünleri kullanır. Eksik teknik değerler uydurulmaz. Dar ekranlar tek kolona döner. PHP ve statik ön izleme aynı varlıkları kullanır.

## 10 Aralık 2026 – iletişim kanalları ve içerik sayfaları
- Ana sayfa sırası: slider, avantajlar, hizmetler, kurumsal, ürünler, uygulamalar ve referanslar, blog, "Müşterilerimiz Ne Diyor?", teklif formu, iletişim ve harita, alt bilgi. Eski teklif bandı formla birleşti; kaydı panelde taslak olarak durur.
- Yüzen WhatsApp düğmesi mobilde dock'un üstünde durur; çerez bildirimi açıkken ve form alanı odaktayken gizlenir.
- Mikro hareketler 180–280 ms; kaydırmayla belirme ilk ekrana uygulanmaz, JavaScript yoksa içerik görünür ve azaltılmış hareket tercihinde kapanır.
- Hizmet ve uygulama detayları ürün vitrini başlığını paylaşır; üçten fazla bölümde masaüstünde yan sütunda içindekiler bulunur.
- İlk ekranda kullanılan dört Poppins dosyası ön yüklenir.

## 11 Aralık 2026 – slider ve sade mobil görünüm (kullanıcı isteği)
- Slider 6 saniyede bir kendiliğinden değişir; parmakla kaydırılabilir. Fare üzerindeyken, klavye odağında, slider ekran dışındayken veya sekme gizliyken bekler. Azaltılmış hareket tercihinde otomatik geçiş yoktur.
- 799 px ve altında: dock varken üst bardaki Teklif Al düğmesi gizlenir; footer'da Hızlı Menü ve Hizmet Alanlarımız katlanır (JavaScript yoksa açık kalır); ana sayfa teklif alanında süreç adımları ve iletişim satırları gizlenir; ana sayfa blog kartları solda görselli kompakt satırdır; aktif slider noktası ilerleme çubuğudur.
- Mobilde kaydırmayla belirme ve dokunma geri bildirimi belirgindir. Azaltılmış hareket tercihinde kapanır. Masaüstü yerleşimi değişmez.

## 11 Aralık 2026 – kesintisiz sayfa akışı (kullanıcı isteği)
- Kullanıcı blok blok görünümün tüm sitede kaldırılmasını, tek akışlı premium bir sayfa istenmesini ve genel tasarım diline dokunulmamasını istedi.
- Ürün ve hizmet detaylarında bölümler ince ayraçla ayrılır; geniş ekranda ürün bölüm başlığı solda, metin sağdadır. Yazı sayfasında metin kutusuz tek kolon, içindekiler dar ekranda yatay kaydırılan tek satırdır.
- Blog kartları kutusuzdur (görsel + metin). Form kapsayıcıları, soru listeleri, tablolar ve teklif çağrısı çerçevesizdir. Ana sayfada bölüm arka planları ve çizgileri birbirine geçer.

## 11 Aralık 2026 – sola hizalı metinler ve modern form alanları
- Ortalı ana sayfa denemesi kullanıcı tarafından geri çevrildi: başlık, alt başlık ve metinler mobil ve masaüstünde sola hizalıdır. İkonlu karolar, ikonlu iletişim butonları ve alt sekmeler kendi içinde ortalı kalır.
- Bölüm sonu butonları ortalı ve eşit genişliktedir; form gönder butonu form genişliğindedir; ayrıntılı form açıklaması butonun üstündedir.
- Tüm ziyaretçi formlarının alan stilleri subpages.css sonundaki tek bloktadır: ikincil renk çerçeve, odakta ışık halkası, özel açılır liste oku, onay kutusu ve dosya alanı. Alan yazısı en az 16 px (iOS yakınlaştırmaz).

## 11 Aralık 2026 – tek sıra butonlar ve yorum fotoğrafı
- Dar ekranda detay sayfası butonları (Teklif Al, WhatsApp, Ürünler) ve kategori süzgeçleri tek sıradadır; kısa etiket kullanılır, uzun açıklama aria-label içindedir.
- Elle girilen müşteri yorumlarına isteğe bağlı profil fotoğrafı eklenebilir (160×160 WebP). Fotoğraf yoksa adın baş harfi gösterilir. Yorum ve fotoğraf yalnız gerçek müşteriden ve izinle girilir; örnek veya uydurma yorum eklenmez.
