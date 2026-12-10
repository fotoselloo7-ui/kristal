# NetVera · Kristal Group blog içerik standardı

## Araştırma ve kapsam

- Türkçe arama sonuçlarındaki konu kapsamını, soru kalıplarını ve mevcut Kristal Group sayfalarını karşılaştır. Tarihi ve doğrulanabilen kaynakları içerik denetiminde kaydet. Arama hacmi veya sıralama verisi ancak ölçüldüyse kullanılır.
- Her yazı için birincil bilgi edinme niyetini ve hizmet sayfasına bırakılan satın alma niyetini belirle. Başlık, H1 ve URL bu ayrımı yansıtır. Hizmet, ürün ve ilişkili blog bağlantılarını okuyucunun işiyle ilişkilendir.
- Ürün koşulu, bakım aralığı veya güvenlik kararı tesise özgüyse gerekçeyi ve doğrulama yolunu açıkla. Bir markanın pazarlama iddiasını teknik referans olarak kullanma. Yetkili teknik kontrol gerektiren işlemleri uygulama talimatı biçiminde verme.

## Metin ve yayın

- Ana metin, alt başlık metinleri ve SSS yanıtları toplam 1.100–1.600 kelimedir. Ana giriş ilk paragrafta soruyu yanıtlar. Sayfada bir H1, dört ila sekiz H2 ve gerektiğinde H3 bulunur.
- İçindekiler gerçek bölüm bağlantılarından oluşturulur. Tablolarda başlık, sütun ve satır etiketleri bulunur. Yazı en az beş özgün soru ve cevap, uygulanabilir kontroller, sonuç ve projeye özel teklif çağrısı içerir.
- Kaynakların çalışma koşullarına ve kapsamına yer ver. Sayısal bir eşik kullanıldığında ürün, belge veya uygulama bağlamını belirt. Gerçek kişi onaylanmadıkça yayıncı olarak Kristal Group gösterilir. Tarihleri CMS kayıtlarından al.
- Taslakları üretimde yalnız yönetici onayıyla yayına aç. Statik müşteri ön izlemesi `noindex,nofollow` kalır ve yalnız repodaki editoryal örnekleri kullanır. Demo aktarımı yönetici tarafından düzenlenmiş kayıtları korur.

## SEO ve yapılandırılmış veri

- Odak, ikincil ve uzun kuyruklu anahtar kelimeler editoryal alanlarda saklanır. Özgün SEO başlığı yaklaşık 50–60, meta açıklaması yaklaşık 140–160 karakterdir. Kısa, ASCII URL, doğru canonical, paylaşım başlığı, açıklaması, görseli ve ALT metni eklenir.
- Yayındaki detay sayfasında `BlogPosting` ve `BreadcrumbList`, listede `CollectionPage` ve `ItemList` kullanılır. Yayıncı ve görseller `Organization` ve `ImageObject` nesneleriyle tanımlanır. SSS görünür HTML'de okunur. Bu kurumsal blogda `FAQPage` işaretlemesi kullanılmaz.
- SEO, GEO ve AIO denetimi kaynak izi, ilk paragraftaki yanıt, tutarlı kavram kullanımı, taranabilir HTML, iç bağlantılar ve teknik işaretleme üzerinden yapılır. Arama motoru sırası veya yapay zekâ cevabında görünme taahhüdü verilmez.

## Görseller

- Her yazının ayrı kapak ve iki içerik görseli 1280 × 720 WebP, paylaşım türevi 1200 × 630 WebP, kart türevi 640 × 360 WebP olur. Ana görseller için yaklaşık 150–250 KB hedefle. Dosya adları içeriği açıklar.
- Kapak öncelikli yüklenir. İçerik görselleri ve kartlar geç yüklenir. Boyutlar HTML'de tanımlanır ve kartlarda uygun boyut `srcset` ile seçilir.
- Üretilmiş tesis, personel ve ekipman görsellerinde sitede etiket gösterilmez (10 Aralık 2026 müşteri kararı). Bu görseller firmanın tesisi, tamamlanmış projesi veya referansı olarak sunulmaz. Blog kartındaki küçük görsel ile Open Graph görseli aynı kapağın türevleridir. Bu türevlerde görseli doğru tarif eden kapak ALT metni kullanılabilir.

## Hizmet, ürün ve uygulama sayfaları (10 Aralık 2026)

- Metinler `database/seeders/kristal-pages/{tür}--{kısa-ad}.md` dosyalarındadır. `php artisan kristal:content-import` yalnız başlangıç metni değişmemiş kayıtlara yazar.
- İlk paragraf tanımı ve doğrudan yanıtı verir. Tek H1, genellikle 4–8 H2, alt konular H3. Hizmet ve ürünlerde seçim tablosu ve en az beş SSS, ilgili sayfalar, kaynaklar ve teklif çağrısı bulunur.
- Hedef uzunluk hizmette 1.200–1.600, üründe 900–1.500 kelimedir; doğrulanabilir yeni bilgi yoksa metin şişirilmez ve eksik SEO raporunda yazılır.
- Kapasite, fiyat, stok, marka, garanti, sertifika ve deneyim bilgisi belge olmadan yazılmaz.
- `FAQPage` işaretlemesi yalnız hizmet, ürün ve uygulama sayfalarında görünen soru-cevaplar için kullanılır.
