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
