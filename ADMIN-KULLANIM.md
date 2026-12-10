# Kristal Group · Yönetim kılavuzu

## E-posta imzası ve banner

**Sistem ve Güvenlik → E-posta İmzası** ekranında ad, görev, iletişim bilgileri ve banner yazılarını düzenleyip kaydedin. İmza siteden giden e-postaların altında görünür; banner için kendi PNG veya JPEG görselinizi de yükleyebilirsiniz (önerilen 1200×300). Webmailde kullanmak için **İmzayı kopyala** düğmesine basıp webmail ayarlarındaki imza alanına yapıştırın. Gerçek görünümü **SMTP Ayarları → SMTP test iletisi gönder** ile kontrol edin.

Panel adresi sitenin HTTPS alan adı altında `/admin`. **Profil** bölümünden güncel parolanızla parola değiştirebilir ve TOTP ayarlarını yönetebilirsiniz. Kurtarma kodlarını parola kasasında tutun.

| Menü | İşlem |
|---|---|
| Yönetim Merkezi | Yayımdaki içerikler, eksikler, talepler, lisans ve yedek durumunu görün. |
| Ana Sayfa Yönetimi / Slider Yönetimi / Avantajlar | Mevcut bölümleri, slaytları ve avantajları düzenleyin. Sıra, yayın durumu ve ön izlemeyi kontrol edin. |
| Kurumsal, Hizmetler, Ürünler, Uygulamalar, Projeler, Referanslar, Blog ve Katalog | İlgili listede kayıt oluşturun. Kapak, başlık, bağlam ve SEO alanlarını tamamlayın. Taslak ön izlemesini kontrol edip onaylanan kaydı yayımlayın. |
| Medya Kütüphanesi | Dosya yükleyin, ALT metnini düzenleyin ve içeriğe kütüphaneden bağlayın. Kullanılan bir dosyayı silmek için önce ilgili bağlantıyı kaldırın veya dosyayı değiştirin. |
| Marka ve Görünüm Ayarları | Onaylı logo, renk ve ölçü ayarlarını yönetin. Ön izlemeyi kullanın. Varsayılana dönüş yalnız marka tercihlerini sıfırlar. |
| Menü Yönetimi / Dil Yönetimi | Menü bağlantılarını yayımdaki sayfalara yöneltin. Dil yayımlanmadan önce sistem metinlerini, içerikleri ve hedef adresleri tamamlayın. Ana sayfa ve formlar dil bazında ayrı koşullara tabidir. |
| SEO Yönetim Merkezi | Eksik SEO kayıtlarına, sabit sayfalara, site haritasına ve 301 yönlendirmelerine ulaşın. Canonical ve indeksleme değişikliklerini yayımdaki sayfada doğrulayın. |
| Teklif ve Mesajlar | Gelen talebi inceleyin, durumunu güncelleyin ve sonuçlandırın. |
| Kullanıcılar ve Yetkiler | Editör hesabı oluşturun ve kanıtlanmış ihtiyaç kadar yetki verin. Ayrılan kullanıcıların erişimini kapatın. |
| Yedekleme ve Sistem / SMTP Ayarları | SQL ve medya yedeklerini oluşturun, saklayın ve ayrı ortamda geri yükleyin. SMTP kaydını yetkili alıcıyla sınayın. |
| Lisans Yönetimi | Alan adı ve lisans süresini kontrol edin. Merkezce doğrulanmış ürüne ait lisansla aktivasyon ve gerektiğinde manuel kontrol yapın. |

Editör içerikleri ve medya kütüphanesini yönetebilir. Kullanıcılar, marka ayarları, talepler, SMTP, lisans ve yedekler yöneticiyle sınırlıdır. Proje görsellerini gerçek tesise ait oldukları ve kullanım izni doğrulandığında yükleyin. Müşteriye açık statik ön izleme onaylı demo içeriğini kullanır. Panel değişiklikleri canlı PHP sitesinde görülür.

**Teklifler.** Talep numarasıyla arama yapın ve **Ayrıntılar** üzerinden proje bilgilerini, ekleri ve durum geçmişini açın. Durum değiştirdiğinizde geçmiş güncellenir. Yönetici notlarını aynı ekrandan kaydedin. Onaylı KVKK aydınlatma metni `kvkk-aydinlatma-metni` kısa adıyla yayımlandığında teklif formu bu sayfaya bağlantı verir.

**Blog.** Yazıları **Blog Yönetimi** bölümünde oluşturun. Metin bölümleri, alt başlıklar ve ilgili hizmet seçimleri yazının içindekiler, H2/H3 ve bağlantılarını oluşturur. Doğrudan yüklenen kapak 1280 × 720 WebP olarak hazırlanır. Ana Sayfa Yönetimi'ndeki `blog` kaydı başlık, açıklama, bağlantı, sıra, görünürlük ve yazı sayısını yönetir. Bölümde ilgili dilde yayında olan yazılar görünür.

Hazır editoryal yazıları `php artisan kristal:blog-import` ile taslak olarak ekleyin. Blog Yönetimi'nde metin içi görselleri, karşılaştırma tablosunu, kaynakları, ilgili ürünleri ve paylaşım verilerini düzenleyebilirsiniz. Onayladığınız yazıları panelden yayımlayın. Aktarım, mevcut yazıları ve düzenlemeleri korur. `--publish-demo` seçeneği yalnız yerel ve test ortamlarında çalışır.

## Destek talepleri ve yanıtlama

- Ziyaretçiler **kristalgroups.com/destek** sayfasından destek talebi açar. E-posta ve konu zorunludur.
- Talep gelince bildirim adresine e-posta gider. **Sistem Maili > Onay e-postası** açıksa ziyaretçiye de "talebiniz alındı" iletisi gider.
- **Destek Talepleri**, **Teklif Talepleri** ve **İletişim Mesajları** listelerinde **Yanıtla** düğmesine basıp metni yazın. Yanıt, imzanızla birlikte müşteriye e-posta olarak gider.
- Yalnız posta sunucusunun kabul ettiği yanıt kaydedilir; **Ayrıntılar** penceresinde "Gönderilen yanıtlar" altında görünür. Destek ve mesaj kayıtları "Yanıtlandı", yeni teklifler "Müşteriyle İletişime Geçildi" olur.
- E-posta adresi olmayan kayıtlarda **Yanıtla** görünmez; telefonla dönüş yapın.
- Müşteri e-postanıza yanıt verirse ileti panele değil, bildirim adresinizin posta kutusuna düşer.

## İletişim, teklif ve SEO ekranları

| Menü | İşlem |
|---|---|
| Site Ayarları | Telefon, WhatsApp, e-posta, yüzen WhatsApp düğmesi ve hazır mesajlar. Sitedeki tüm bağlantılar bu kayıttan gelir. |
| Konum ve Harita | Google Haritalar yerleştirme adresi, işletme bağlantısı, Place ID, görünürlük ve yükseklik. |
| Müşteri Yorumları | Kaynak seçimi: panelde eklenen müşteri yorumları veya Google. Elle girilen yorum yalnız "yayınla" ve "gerçek yorum, izin alındı" işaretliyse görünür. Google için kart sayısı, yıldız filtresi, günlük istek sınırı ve bağlantı sınaması; API anahtarı panele girilmez. |
| SMTP Ayarları | Sunucu, port, şifreleme, gönderen, bildirim adresi ve isteğe bağlı "talebiniz alındı" iletisi. |
| Teklif Talepleri | Kaynak (ana sayfa, teklif sayfası vb.) ve bildirim durumunu görün; gönderilemeyen bildirimi yeniden gönderin. |
| SEO Denetimi | Eksik başlık, açıklama, bağlantı ve görsel metni uyarıları; ilgili kayda geçiş. Puan NetVera kontrol listesidir. |
| Ana Sayfa Yönetimi | `reviews`, `quote` ve `location` bölümlerinin başlığı, açıklaması, sırası ve görünürlüğü. |

İçerik formundaki **SEO** sekmesinde odak terim, arama niyeti, paylaşım başlığı ve görseli ile arama ve sosyal paylaşım ön izlemesi bulunur.
