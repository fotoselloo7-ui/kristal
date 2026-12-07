# Kristal Group — NetVera Corporate CMS

Laravel 13 / PHP 8.3+ / MySQL / Filament 5 kurumsal site başlangıcı.
- PROJECT.md: bağlayıcı tasarım ve proje kapsamı.
- AGENTS.md: kodlama ajanı kuralları.
- docs/: GitHub Pages statik ön izleme (PHP ve admin çalışmaz).
- resources/views/: Blade şablonları.

## Windows CMD
```bat
cd /d "%USERPROFILE%\Desktop"
git clone https://github.com/fotoselloo7-ui/kristal.git
cd kristal
start "" docs\index.html
```

## Laravel kurulumu (PHP 8.3+, Composer, MySQL ve gerekli PHP eklentileri)
```bat
composer install
copy .env.example .env
php artisan key:generate
```
MySQL'de kristal veritabanını oluşturup .env içindeki DB bilgilerini güncelle. Ardından:
```bat
php artisan migrate
php artisan kristal:admin
php artisan serve
```
Site: http://127.0.0.1:8000 — Yönetim: http://127.0.0.1:8000/admin
Admin giriş iskeleti vardır; içerik kaynakları henüz geliştirilmedi. Bağımlılıklar ve çalışma zamanı henüz test edilmedi. Composer lock ilk başarılı kurulumdan sonra commit edilmeli.

## Ön izleme
GitHub Settings > Pages > Deploy from a branch > main > /docs > Save.
`php artisan kristal:preview` Blade ana sayfasından docs/index.html üretir. Özel veri ve gerçek formlar ön izlemeye eklenmez. Tasarım şimdilik şematik; gerçek logo ve fotoğraflar bekleniyor.

## Güvenlik
Repo public. .env, vendor, müşteri verileri, özel belgeler, SQL yedekleri ve anahtarlar commit edilmez. Canlıda web kökü public/ olmalı. APP_DEBUG=false ve HTTPS zorunlu.
