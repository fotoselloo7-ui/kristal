<?php

return [
    'collections' => [
        'page' => ['kurumsal', 'Kurumsal'],
        'service' => ['hizmetler', 'Hizmet Alanlarımız'],
        'product' => ['urunler', 'Ürünlerimiz'],
        'application' => ['uygulamalar', 'Uygulama Alanları'],
        'project' => ['projeler', 'Projeler'],
        'reference' => ['referanslar', 'Referanslar'],
        'post' => ['blog', 'Blog'],
        'catalog' => ['e-katalog', 'E-Katalog'],
        'legal' => ['yasal', 'Yasal Bilgiler'],
    ],
    'sections' => ['hero', 'benefits', 'services', 'about', 'products', 'applications', 'blog', 'cta', 'reviews', 'quote', 'location'],
    'types' => [
        'section' => 'Ana Sayfa Bölümleri', 'slide' => 'Slaytlar', 'benefit' => 'Avantajlar',
        'menu' => 'Menüler', 'page' => 'Kurumsal Sayfalar', 'service' => 'Hizmetler',
        'product' => 'Ürünler', 'service-category' => 'Hizmet Kategorileri',
        'product-category' => 'Ürün Kategorileri', 'application' => 'Uygulamalar', 'project' => 'Projeler',
        'reference' => 'Referanslar', 'post' => 'Blog', 'catalog' => 'E-Katalog', 'legal' => 'Yasal Sayfalar',
    ],
    'icons' => [
        'shield-check', 'settings', 'handshake', 'headset', 'snowflake', 'cpu', 'fan', 'wind',
        'warehouse', 'cloud', 'thermometer-snowflake', 'drafting-compass', 'users', 'award',
        'leaf', 'apple', 'truck', 'beef', 'milk',
    ],
    'inquiry_recipient' => env('KRISTAL_INQUIRY_RECIPIENT'),
    'require_totp' => (bool) env('KRISTAL_REQUIRE_TOTP', false),
    'install_enabled' => (bool) env('KRISTAL_INSTALL_ENABLED', false),
    'install_token_hash' => env('KRISTAL_INSTALL_TOKEN_HASH'),
    'license_product' => env('NETVERA_LICENSE_PRODUCT'),
    'version' => '1.0.0',
    // Staging and pre-launch installs stay out of search results until the release checks pass.
    'indexing' => (bool) env('KRISTAL_INDEXING', true),
    'google_places_key' => env('GOOGLE_PLACES_API_KEY'),
    'metrics_enabled' => (bool) env('KRISTAL_METRICS_ENABLED', false),
    'iso_languages' => 'aa ab ae af ak am an ar as av ay az ba be bg bh bi bm bn bo br bs ca ce ch co cr cs cu cv cy da de dv dz ee el en eo es et eu fa ff fi fj fo fr fy ga gd gl gn gu gv ha he hi ho hr ht hu hy hz ia id ie ig ii ik io is it iu ja jv ka kg ki kj kk kl km kn ko kr ks ku kv kw ky la lb lg li ln lo lt lu lv mg mh mi mk ml mn mr ms mt my na nb nd ne ng nl nn no nr nv ny oc oj om or os pa pi pl ps pt qu rm rn ro ru rw sa sc sd se sg si sk sl sm sn so sq sr ss st su sv sw ta te tg th ti tk tl tn to tr ts tt tw ty ug uk ur uz ve vi vo wa wo xh yi yo za zh zu',
    'dump_binary' => env('KRISTAL_MYSQLDUMP_BINARY', 'mysqldump'),
    'analytics_id' => env('KRISTAL_ANALYTICS_ID'),
    'ads_id' => env('KRISTAL_ADS_ID'),
];
