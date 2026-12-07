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
    'sections' => ['hero', 'benefits', 'services', 'about', 'products', 'applications', 'cta'],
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
    'dump_binary' => env('KRISTAL_MYSQLDUMP_BINARY', 'mysqldump'),
    'analytics_id' => env('KRISTAL_ANALYTICS_ID'),
    'ads_id' => env('KRISTAL_ADS_ID'),
    'locales' => ['tr' => 'Türkçe', 'en' => 'English (taslak)'],
];
