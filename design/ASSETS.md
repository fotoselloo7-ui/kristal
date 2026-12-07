# Tasarım kaynakları ve web dosyaları

Onaylı PNG'ler sohbet eklerinden baytları korunarak bu klasöre alındı. Eklerin boyutları uygulama şartnamesiyle eşleşir. Aşağıdaki SHA-256 değerleri sohbet eklerine aittir. Uygulama şartnamesi önceki arşiv değerlerini korur.

| Dosya | Piksel | SHA-256 |
| --- | ---: | --- |
| logo-approved.png | 2048 × 682 | 843b59526d59621c388ded451224b3f2a505eb4b4f79876912383947f2735e75 |
| homepage-reference.png | 841 × 1870 | 8bb9bc138a99b60d10fd5586180b06ae7803669d98ad0a458dc797da197adc49 |

WebP dosyaları [public/site/images](../public/site/images) altında bulunur. Logo ve favicon onaylı PNG'den kırpılıp küçültüldü. Turkuaz dalga logo türevinde korundu. Yerleşim, başlıklar ve kontroller Blade, CSS ve JavaScript ile oluşturuldu.

## Fotoğraf üretim istemleri

Yerleşik ImageGen aracıyla hazırlanan temsili fotoğraflarda ana sayfa maketi renk, kadraj ve kompozisyon referansı olarak kullanıldı. Hizmet ve ürün serilerinin her hücresi ayrı WebP dosyasına kırpıldı. İstemlerde ekipman ve tesis üzerinde yazı, logo ve marka olmaması istendi.

| Web dosyaları | İstemdeki konu ve kompozisyon |
| --- | --- |
| hero.webp, og.webp | 3:1 panorama, sağda turkuaz endüstriyel soğutma kompresörü, paslanmaz borular ve beton zemin, solda HTML metni için lacivert boşluk |
| slide-cold.webp | 3:1 panorama, sağda yalıtımlı soğuk oda kapıları, sarı koruma direkleri ve mavi tavan ışığı, solda koyu metin alanı |
| slide-project.webp | 3:1 panorama, sağda çelik tezgâh, beyaz baret ve mühendislik çizimleri, arkada endüstriyel borular, solda koyu metin alanı |
| building.webp | 2:1 mavi saat mimari fotoğrafı, sol tarafta cam köşeli metal tesis, sıcak iç aydınlatma ve koyu alacakaranlık göğü |
| cold-room, plant, condensers, hvac, produce, controlled, freezing, engineering | 4×2 fotoğraf dizisi. Soğuk oda koridoru, kompresör, hava soğutmalı kondenser, HVAC ünitesi, meyve kasaları, atmosfer kontrollü oda, şoklama kapıları, baret ve proje çizimleri |
| unit, compressor, evaporator, panels, food, logistics, meat, dairy | 4×2 fotoğraf dizisi. Koyu stüdyo zemininde dört soğutma ürünü, ardından meyve deposu, lojistik rampaları, et işleme tesisi ve süt dolum hattı |
| cta.webp | Panoramik mavi saat dağ manzarası, en sağda karlı sırtlar, solda metne uygun lacivert gökyüzü |

Poppins ve Lucide lisansları [public/site](../public/site) altında yer alır.
