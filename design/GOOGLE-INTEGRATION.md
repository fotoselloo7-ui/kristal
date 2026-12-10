# Google Haritalar ve yorum entegrasyonu

## Harita

- Teslim edilen yerleştirme adresi ana sayfa ve iletişim sayfasında kullanılır. Geç yüklenir, başlığı vardır, Google atfı görünür.
- 10 Aralık 2026 tarayıcı kontrolü: `https://www.google.com/maps?cid=974549227096406248` işletme kaydını ve "Yol Tarifi Al" bağlantısı hedef olarak aynı işletmeyi (Mahmutlar, Atatürk Cad. No:10, 07460 Alanya/Antalya) açtı.
- Bu adres Google kaydında görülen bilgidir; müşteri onayı olmadan site metnine veya yapılandırılmış veriye adres olarak yazılmadı.
- Panel: **Konum ve Harita** (`/admin/konum-harita`). Yalnız `https://www.google.com/maps/embed?...` biçimi kabul edilir.
- Harita görüntülendiğinde Google ziyaretçi verisi işleyebilir. Sayfada kısa not vardır; gizlilik metninde de belirtilmelidir.

## Müşteri yorumları (Places API New) · BEKLİYOR

Entegrasyon hazır, gerçek anahtar ve Place ID olmadığı için **gerçek Google yanıtıyla sınanmadı**. Testler taklit yanıt kullanır. Anahtar yokken ana sayfada yalnız "Müşterilerimiz Ne Diyor?" başlığı ve Google Haritalar bağlantısı görünür; yorum üretilmez.

### Açmak için

1. Google Cloud projesinde faturalandırmayı etkinleştirin (ücretli hizmettir; onay sizindir) ve **Places API (New)** hizmetini açın.
2. Anahtar oluşturun. API kısıtı yalnız Places API (New), uygulama kısıtı sunucunun çıkış IP adresi olsun.
3. Anahtarı yalnız sunucudaki `.env` dosyasına `GOOGLE_PLACES_API_KEY=` olarak yazın.
4. [Place ID Finder](https://developers.google.com/maps/documentation/places/web-service/place-id) ile işletmenin Place ID değerini alıp **Konum ve Harita** ekranına girin.
5. **Müşteri Yorumları** ekranında yorum kaynağını **Google yorumları** yapın, entegrasyonu açın ve **Bağlantıyı sına ve ön izle** ile doğrulayın.

### Davranış ve maliyet

- Yorum alanı "Place Details Enterprise + Atmosphere" ücret grubuna girer. Güncel fiyat ve ücretsiz kota için [Google'ın fiyat sayfasını](https://developers.google.com/maps/billing-and-pricing/pricing) kontrol edin.
- Google en çok 5 yorum döndürür. Yorum içeriği saklanmaz ve önbelleğe alınmaz; her gösterimde istek atılır.
- Maliyet sınırı panelde günlük istek sayısıdır (varsayılan 200). Sınır dolunca yalnız bağlantı gösterilir. Google Cloud tarafında da kota ve bütçe uyarısı tanımlayın.
- Yorumlar `Review` veya `AggregateRating` yapılandırılmış verisine eklenmez.
- Kaynaklar: [Place Details](https://developers.google.com/maps/documentation/places/web-service/place-details) · [Places politikaları](https://developers.google.com/maps/documentation/places/web-service/policies) · [Değerlendirme işaretlemesi](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
