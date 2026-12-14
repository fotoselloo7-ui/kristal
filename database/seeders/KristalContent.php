<?php

namespace Database\Seeders;

final class KristalContent
{
    public static function settings(): array
    {
        return [
            'title' => 'Kristal Group',
            'company' => 'Soğutma Proje Taahhüt LTD. ŞTİ.',
            'phone' => '0541 225 10 07',
            'mobile' => null,
            'domain' => 'kristalgroups.com',
            'description' => 'Endüstriyel soğutma ve iklimlendirme için projelendirme, ekipman ve uygulama çözümleri.',
            'email' => 'info@kristalgroups.com',
            'address' => null,
            'whatsapp' => '0541 225 10 07',
        ];
    }

    public static function records(): array
    {
        return array_map(function (array $record): array {
            $record = KristalPages::merge($record);
            if ($seo = self::recordSeo()[$record['type'].'/'.$record['slug']] ?? null) {
                $record['meta'] += ['seo_title' => $seo[0], 'seo_description' => $seo[1]];
            }

            return $record;
        }, self::starterRecords());
    }

    /** Search titles and descriptions for corporate and category pages. */
    public static function recordSeo(): array
    {
        return [
            'page/hakkimizda' => ['Hakkımızda ve Şirket Bilgisi', 'Kristal Group Soğutma Proje Taahhüt LTD. ŞTİ. hakkında bilgi: endüstriyel soğutma ihtiyaçlarına yönelik projelendirme ve taahhüt çözümleri.'],
            'page/vizyon-misyon' => ['Vizyon ve Misyon', 'Kristal Group çalışma yaklaşımı: ihtiyacın doğru belirlenmesi, uygun ekipman seçimi ve enerji kullanımının tasarımın başında ele alınması.'],
            'page/kalite' => ['Kalite Yaklaşımı', 'Soğutma uygulamalarında ekipman seçimi, bakım erişimi ve devreye alma kontrollerinin tesisin kullanım koşullarıyla birlikte ele alınması.'],
            'page/belgeler' => ['Kurumsal Belgeler', 'Kristal Group kurumsal belge sayfası. Yayımlanan belgeler burada listelenir; güncel belge talebi için iletişim kanallarını kullanabilirsiniz.'],
            'service-category/soguk-depolama' => ['Soğuk Depolama Hizmetleri', 'Soğuk oda, soğuk hava deposu, atmosfer kontrollü depolama ve şoklama hizmetlerini kullanım amacına göre inceleyin.'],
            'service-category/makine-sistemleri' => ['Soğutma Makine Sistemleri Hizmetleri', 'Soğutma makine sistemleri, hava soğutmalı kondenser, endüstriyel iklimlendirme ve anahtar teslim proje hizmetlerini inceleyin.'],
            'product/carpma-kapi' => ['Çarpma Soğuk Oda Kapısı', 'Çarpma (menteşeli) soğuk oda kapısı: kanat kalınlığı, yüzey kaplaması, conta, rezistans ve içeriden açma donanımı seçimi için bilgi ve teklif.'],
            'product/surgulu-kapi' => ['Sürgülü Soğuk Oda Kapısı', 'Sürgülü soğuk oda kapısı: geniş açıklık, palet ve forklift geçişi, ray düzeni ve sızdırmazlık seçimi için bilgi ve teklif talebi.'],
            'product/flap-kapi' => ['Flap Kapı', 'Flap kapı: iki yöne açılan, kendiliğinden kapanan hafif geçiş kapısı. Kullanım alanları ve teklif için gereken ölçü bilgileri.'],
            'product-category/sogutma-ekipmanlari' => ['Soğutma Cihazları', 'Soğutma cihazları, evaporatörler, nemlendirme üniteleri ve kontrolörler için seçim ölçütleri, kullanım alanları ve teklif talebi bilgileri.'],
            'product-category/oda-bilesenleri' => ['Soğuk Oda Bileşenleri', 'Soğuk oda panelleri, kapıları, raf sistemleri ve LED aydınlatma: yalıtım, yerleşim, montaj ve teklif için gereken ölçüler.'],
        ];
    }

    /** Defaults for pages that are not content records. */
    public static function staticSeo(): array
    {
        $pages = [
            '/' => ['Endüstriyel Soğutma Sistemleri ve Soğuk Oda', 'Kristal Group; soğuk oda, soğuk hava deposu, soğutma makine sistemleri ve iklimlendirme için projelendirme, ekipman ve uygulama çözümleri sunar.'],
            '/kurumsal' => ['Kurumsal Bilgiler ve Yaklaşımımız', 'Kristal Group hakkında kurumsal bilgiler: hakkımızda, vizyon ve misyon, soğutma projelerinde kalite yaklaşımı ve belgeler.'],
            '/hizmetler' => ['Endüstriyel Soğutma Hizmetleri', 'Soğuk oda kurulumu, depolama, makine sistemleri, kondenser, iklimlendirme, şoklama ve anahtar teslim proje hizmetleri.'],
            '/urunler' => ['Soğuk Oda Ürünleri', 'Soğuk oda panelleri, soğuk oda kapıları, raf sistemleri ve LED aydınlatma için seçim bilgileri ve teklif talebi.'],
            '/uygulamalar' => ['Soğutma Uygulama Alanları', 'Gıda ve tarım depolama, soğuk zincir, et ve süt tesislerinde soğutma ihtiyaçlarını ve çözüm yaklaşımını inceleyin.'],
            '/blog' => ['Endüstriyel Soğutma Blogu', 'Soğuk oda, depolama, enerji verimliliği, bakım ve soğuk zincir konularında kaynakları belirtilen Türkçe rehber yazılar.'],
            '/iletisim' => ['İletişim ve Konum', 'Kristal Group telefon, WhatsApp, e-posta ve harita konum bilgileri. Sorunuzu iletişim formuyla doğrudan gönderebilirsiniz.'],
            '/teklif' => ['Soğutma Projesi İçin Teklif Alın', 'Soğuk oda, depo veya soğutma sistemi projenizin bilgilerini iletin; teknik değerlendirme ve teklif talebi oluşturun.'],
            '/site-haritasi' => ['Site Haritası ve Tüm Sayfalar', 'Kristal Group web sitesindeki hizmet, ürün, uygulama alanı, blog yazısı ve kurumsal sayfaların tamamının listesi.'],
        ];

        return array_map(fn (array $seo) => ['seo_title' => $seo[0], 'seo_description' => $seo[1]], $pages);
    }

    /** The short starter records; also used to tell untouched copy from panel edits. */
    public static function starterRecords(): array
    {
        $sections = [
            ['hero', 'Ana Sayfa Slaytları'],
            ['benefits', 'Avantajlar'],
            ['services', 'Hizmet Alanlarımız', 'ÇÖZÜMLERİMİZ', 'Endüstriyel soğutma ve iklimlendirme ihtiyaçlarınıza, projeden devreye almaya kadar uygun çözümler.', null, '/hizmetler', 'Hizmetleri İncele'],
            ['about', 'KRİSTAL GROUP', 'HAKKIMIZDA', 'Endüstriyel soğutma alanında gıda, lojistik, tarım ve sanayinin farklı ihtiyaçlarına yönelik projelendirme ve uygulama çözümleri.', 'building.webp', '/kurumsal/hakkimizda', 'Kurumsal Bilgi'],
            ['products', 'Ürünlerimiz', 'ÜRÜNLERİMİZ', 'Endüstriyel soğutma sistemlerinde farklı kapasite ve kullanım ihtiyaçlarına yönelik ekipmanları inceleyin.', null, '/urunler', 'Tüm Ürünleri İncele'],
            ['applications', 'Uygulama ve Referanslarımız', 'UYGULAMALAR', 'Endüstriyel soğutma çözümlerinin farklı sektörlerdeki uygulama alanlarını inceleyin.', null, '/referanslar', 'Tüm Referansları Gör'],
        ];

        $slides = [
            ['tazelik', 'Zaman Durur,', 'Tazelik Kalır', 'Endüstriyel Soğutma Sistemleri ile Üretiminizde Verimlilik, Ürünlerinizde Maksimum Tazelik.', 'hero.webp', '/teklif', 'Teklif Al', '/hizmetler', 'Hizmetleri İncele'],
            ['soguk-odalar', 'Soğuk Odalar', 'Projeye Özel', 'Depolama hacmine, ürün türüne ve sıcaklık gereksinimlerine göre soğutma çözümleri.', 'slide-cold.webp', '/hizmetler/endustriyel-sogutma', 'Hizmeti İncele', '/teklif', 'Teklif Al'],
            ['projelendirme', 'Projelendirme', 've Uygulama', 'Tesisinizin ihtiyaçlarına göre ekipman seçimi, kurulum ve devreye alma.', 'slide-project.webp', '/hizmetler/proje-muhendislik', 'Hizmeti İncele', '/teklif', 'Teklif Al'],
        ];

        $benefits = [
            ['verimlilik', 'Yüksek Verimlilik', 'Düşük Enerji Maliyeti', 'shield-check', 'benefits'],
            ['muhendislik', 'Projeye Özel', 'Mühendislik Çözümleri', 'settings', 'benefits'],
            ['kurulum', 'Anahtar Teslim', 'Kurulum ve Devreye Alma', 'handshake', 'benefits'],
            ['teknik', 'Teknik Servis', 've Destek', 'headset', 'benefits'],
            ['ekip', 'Mühendislik', 've Projelendirme', 'users', 'about'],
            ['kalite', 'Kalite Odaklı', 'Ekipman Seçimi', 'award', 'about'],
            ['enerji', 'Enerji Verimli', 'Çözümler', 'leaf', 'about'],
        ];

        $services = [
            ['endustriyel-sogutma', 'Endüstriyel Soğutma', 'Soğuk Odalar', 'cold-room.webp', 'snowflake', 'soguk-depolama', 'Soğuk oda tasarımında ürün türü, hedef sıcaklık ve giriş çıkış sıklığı birlikte değerlendirilir. Yalıtım ve soğutma kapasitesi, bu işletme koşullarına göre belirlenir.'],
            ['sogutma-makine-sistemleri', 'Soğutma', 'Makine Sistemleri', 'plant.webp', 'cpu', 'makine-sistemleri', 'Soğutma makine grupları, tesisin kapasite ihtiyacına ve çalışma sıcaklıklarına göre seçilir. Kontrol, servis erişimi ve yük değişimleri projelendirme sırasında ele alınır.'],
            ['hava-sogutmali-kondenserler', 'Hava Soğutmalı', 'Kondenserler', 'condensers.webp', 'fan', 'makine-sistemleri', 'Hava soğutmalı kondenser seçiminde dış ortam sıcaklığı, hava akışı ve ses koşulları dikkate alınır. Yerleşim planı, bakım erişimini ve havalandırmayı desteklemelidir.'],
            ['iklimlendirme', 'İklimlendirme', '(HVAC) Sistemleri', 'hvac.webp', 'wind', 'makine-sistemleri', 'Endüstriyel iklimlendirme tasarımı, hedef sıcaklık ve nem koşullarını, taze hava ihtiyacını ve mekânın çalışma düzenini birlikte ele alır.'],
            ['depolama-muhafaza', 'Depolama ve', 'Muhafaza Sistemleri', 'produce.webp', 'warehouse', 'soguk-depolama', 'Muhafaza koşulları ürünün sıcaklık ve nem toleransına göre planlanır. Raf yerleşimi ve hava dolaşımı, deponun kullanım düzenine göre değerlendirilir.'],
            ['atmosfer-kontrollu-depolama', 'Atmosfer Kontrollü', 'Depolama (CA)', 'controlled.webp', 'cloud', 'soguk-depolama', 'Atmosfer kontrollü depolamada sıcaklığın yanı sıra oda içindeki gaz bileşimi izlenir. Oda sızdırmazlığı ve ölçüm bileşenleri uygulamanın temel parçalarıdır.'],
            ['soklama', 'Şoklama ve', 'Hızlı Soğutma', 'freezing.webp', 'thermometer-snowflake', 'soguk-depolama', 'Hızlı soğutma ve şoklama kapasitesi, ürünün giriş sıcaklığına, parti yüküne ve hedef soğutma süresine göre belirlenir.'],
            ['proje-muhendislik', 'Proje, Mühendislik', 've Anahtar Teslim Kurulum', 'engineering.webp', 'drafting-compass', 'makine-sistemleri', 'Projelendirme, tesis verilerinin ve kullanım koşullarının değerlendirilmesiyle başlar. Ekipman seçimi, tesisat güzergâhı, montaj ve devreye alma adımları bu plana göre ele alınır.'],
        ];

        $products = [
            ['sogutma-gruplari', 'Soğutma Grupları', '(Kondenser & Evaporatör)', 'unit.webp', 'sogutma-ekipmanlari', 'Soğutma grubu seçiminde kapasite, çalışma sıcaklıkları ve montaj alanı dikkate alınır.'],
            ['sogutma-kompresorleri', 'Soğutma Kompresörleri', null, 'compressor.webp', 'sogutma-ekipmanlari', 'Kompresör seçimi ortam şartlarına, soğutucu akışkana, yük aralığına ve çalışma koşullarına bağlıdır.'],
            ['evaporatorler', 'Evaporatörler', '(Hava Soğutucular)', 'evaporator.webp', 'sogutma-ekipmanlari', 'Evaporatör seçiminde hava debisi, nem, defrost gereksinimi ve ürünün soğutma sıcaklığı değerlendirilir.'],
            ['nemlendirme-uniteleri', 'Nemlendirme Üniteleri', null, 'product-humidity.webp', 'sogutma-ekipmanlari', 'Taze ürün depolarında bağıl nem, ürünün ihtiyacına ve oda koşullarına göre dengelenir.'],
            ['soguk-oda-kontrolorleri', 'Kontrolörler ve Yedek Parçalar', null, 'product-controller.webp', 'sogutma-ekipmanlari', 'Kontrolör ve yedek parça seçimi mevcut cihazın modeline, soğutucu akışkanına ve elektrik beslemesine göre yapılır.'],
            ['soguk-oda-panelleri', 'Soğuk Oda Panelleri', null, 'product-panel.webp', 'oda-bilesenleri', 'Panel kalınlığı, yüzey kaplaması ve sızdırmazlık, oda sıcaklığına ve kullanım koşullarına göre seçilir.'],
            ['soguk-oda-kapilari', 'Soğuk Oda Kapıları', null, 'product-door.webp', 'oda-bilesenleri', 'Kapı tipi ve net açıklık, oda sıcaklığına ve geçiş düzenine göre seçilir.'],
            ['soguk-oda-raf-sistemleri', 'Soğuk Oda Raf Sistemleri', null, 'product-shelving.webp', 'oda-bilesenleri', 'Raf düzeni, depolanan ürünün ağırlığına, ambalajına ve hava dolaşımına göre planlanır.'],
            ['soguk-oda-led-aydinlatma', 'LED Aydınlatma Armatürleri', null, 'product-lighting.webp', 'oda-bilesenleri', 'Armatür seçimi oda sıcaklığına, nem koşullarına ve raf yerleşimine göre yapılır.'],
        ];

        $applications = [
            ['gida-tarim-depolama', 'Gıda ve', 'Tarım Depolama', 'food.webp', 'apple', 'Hasat sonrası depolamada ürün türüne uygun sıcaklık ve nem koşulları, yükleme düzeniyle birlikte planlanır.'],
            ['soguk-zincir', 'Soğuk Zincir', 'Lojistiği', 'logistics.webp', 'truck', 'Soğuk zincir depolarında yükleme, kısa süreli bekleme ve depolama alanları arasındaki sıcaklık sürekliliği değerlendirilir.'],
            ['et-urunleri', 'Et ve Et Ürünleri', 'İşleme Tesisleri', 'meat.webp', 'beef', 'Et işleme tesislerinde hazırlık, işleme, muhafaza ve sevkiyat alanları farklı soğutma koşulları gerektirebilir.'],
            ['sut-urunleri', 'Süt ve Süt Ürünleri', 'Tesisleri', 'dairy.webp', 'milk', 'Süt ve süt ürünlerinde proses soğutması ile bitmiş ürün muhafazası ayrı sıcaklık gereksinimlerine göre planlanır.'],
        ];

        $records = [];
        foreach ($sections as $order => $row) {
            [$slug, $title, $kicker, $excerpt, $cover, $link, $button] = array_pad($row, 7, null);
            if ($slug === 'services') {
                $button = 'Tüm Hizmetleri İncele';
            }
            $records[] = self::record('section', $slug, $title, $order, $excerpt, null, $cover, compact('kicker', 'link', 'button'));
        }
        $records[] = self::blogSection(count($sections));
        array_push($records, ...self::channelSections(count($sections) + 1));
        foreach ($slides as $order => [$slug, $title, $accent, $excerpt, $cover, $link, $button, $secondary_link, $secondary_button]) {
            $records[] = self::record('slide', $slug, $title, $order, $excerpt, null, $cover, compact('accent', 'link', 'button', 'secondary_link', 'secondary_button') + ['kicker' => 'ENDÜSTRİYEL SOĞUTMA ÇÖZÜMLERİ']);
        }
        foreach ($benefits as $order => [$slug, $title, $subtitle, $icon, $placement]) {
            $records[] = self::record('benefit', $slug, $title, $order, meta: compact('subtitle', 'icon', 'placement'));
        }
        foreach ($services as $order => [$slug, $title, $subtitle, $cover, $icon, $category, $body]) {
            $records[] = self::record('service', $slug, $title, $order, null, $body, $cover, compact('subtitle', 'icon', 'category') + ['featured' => true]);
        }
        foreach ($products as $order => [$slug, $title, $subtitle, $cover, $category, $body]) {
            $records[] = self::record('product', $slug, $title, $order, null, $body, $cover, compact('subtitle', 'category') + ['featured' => true]);
        }
        // Door types are sub tabs of the door page, not separate cards in the listing.
        foreach ([
            ['carpma-kapi', 'Çarpma Kapı', 'panels.webp', 'Çarpma (menteşeli) soğuk oda kapısı küçük ve yaya geçişli odalarda pratiktir. Kanat menteşe üzerinde açılır; conta ve kilit düzeni sızdırmazlığı sağlar.'],
            ['surgulu-kapi', 'Sürgülü Kapı', 'product-door.webp', 'Sürgülü soğuk oda kapısı kanadı ray üzerinde yana kayar. Geniş açıklıklarda, palet ve forklift geçişinde ve dar koridorlarda yer kazandırır.'],
            ['flap-kapi', 'Flap Kapı', null, 'Flap kapı, iki yöne açılıp kendiliğinden kapanan hafif kanatlı geçiş kapısıdır. Sık girilen hazırlık ve işleme alanlarında geçişi hızlandırır.'],
        ] as $order => [$slug, $title, $cover, $body]) {
            $records[] = self::record('product', $slug, $title, count($products) + $order, null, $body, $cover,
                ['subtitle' => null, 'category' => 'oda-bilesenleri', 'parent' => 'soguk-oda-kapilari', 'featured' => false]);
        }
        foreach ($applications as $order => [$slug, $title, $subtitle, $cover, $icon, $body]) {
            $records[] = self::record('application', $slug, $title, $order, null, $body, $cover, compact('subtitle', 'icon') + ['featured' => true]);
        }
        foreach ([
            ['page', 'hakkimizda', 'Hakkımızda', 'Kristal Group Soğutma Proje Taahhüt LTD. ŞTİ., endüstriyel soğutma ihtiyaçlarına yönelik projelendirme ve taahhüt çözümleri sunar.'],
            ['page', 'vizyon-misyon', 'Vizyon ve Misyon', 'Proje ihtiyaçlarının belirlenmesi, uygun ekipmanın seçilmesi ve enerji kullanımının tasarımın başından itibaren değerlendirilmesi çalışma yaklaşımımızı oluşturur.'],
            ['page', 'kalite', 'Kalite', 'Soğutma uygulamalarında ekipman seçimi, bakım erişimi ve devreye alma kontrolleri tesisin kullanım koşullarıyla birlikte ele alınır.'],
            ['page', 'belgeler', 'Belgeler', 'Yayımlanmış kurumsal belge bulunmuyor.'],
            ['service-category', 'soguk-depolama', 'Soğuk Depolama', null],
            ['service-category', 'makine-sistemleri', 'Makine Sistemleri', null],
            ['product-category', 'sogutma-ekipmanlari', 'Cihazlar', null],
            ['product-category', 'oda-bilesenleri', 'Soğuk Oda Bileşenleri', null],
        ] as $order => [$type, $slug, $title, $body]) {
            $records[] = self::record($type, $slug, $title, $order, body: $body, meta: $slug === 'sogutma-ekipmanlari' ? ['own_menu' => true] : []);
        }
        foreach ([
            ['anasayfa', 'Anasayfa', '/'],
            ['kurumsal', 'Kurumsal', '/kurumsal'],
            ['hizmetler', 'Hizmet Alanlarımız', '/hizmetler'],
            ['cihazlar', 'Cihazlar', '/urunler/kategori/sogutma-ekipmanlari'],
            ['urunler', 'Ürünler', '/urunler'],
            ['uygulamalar', 'Uygulamalar', '/uygulamalar'],
            ['referanslar', 'Referanslar', '/referanslar'],
            ['iletisim', 'İletişim', '/iletisim'],
        ] as $order => [$slug, $title, $link]) {
            $records[] = self::record('menu', $slug, $title, $order, meta: compact('link'));
        }

        return $records;
    }

    public static function blogSection(int $order): array
    {
        return self::record('section', 'blog', 'Blog ve Sektörel Bilgiler', $order,
            'Endüstriyel soğutma teknolojileri, enerji verimliliği ve sektörel gelişmeler hakkında güncel bilgiler.',
            meta: ['kicker' => 'BİLGİ MERKEZİ', 'button' => 'Tüm Blog Yazılarını İncele', 'link' => '/blog', 'post_limit' => 3]);
    }

    /** Review, quote and location sections that close the homepage. */
    public static function channelSections(int $order): array
    {
        return [
            self::record('section', 'reviews', 'Müşterilerimiz Ne Diyor?', $order,
                'Müşterilerimizin değerlendirmelerini inceleyin.', meta: ['kicker' => 'MÜŞTERİ GÖRÜŞLERİ']),
            self::record('section', 'quote', 'Projenize Özel Teklif Alın', $order + 1,
                'Endüstriyel soğutma ihtiyaçlarınızı bize iletin. Projenize uygun çözüm için teknik değerlendirme talep edin.',
                cover: 'cta.webp', meta: ['kicker' => 'PROJENİZ İÇİN']),
            self::record('section', 'location', 'İletişim ve Konum', $order + 2,
                'Telefon, WhatsApp veya e-posta ile bize ulaşın; konumumuzu haritada görün.', meta: ['kicker' => 'BİZE ULAŞIN']),
        ];
    }

    private static function record(string $type, string $slug, string $title, int $sort_order, ?string $excerpt = null, ?string $body = null, ?string $cover = null, array $meta = []): array
    {
        if ($cover !== null) {
            $meta['illustrative'] = true;
            $meta['alt'] = match ($cover) {
                'hero.webp', 'plant.webp' => 'Endüstriyel soğutma makine dairesi ve turkuaz kompresör',
                'slide-cold.webp', 'cold-room.webp' => 'Yalıtımlı kapıların sıralandığı soğuk oda koridoru',
                'slide-project.webp', 'engineering.webp' => 'Baret ve endüstriyel tesis proje çizimleri',
                'building.webp' => 'Mavi saat ışığında cam ve metal cepheli tesis',
                'food.webp', 'produce.webp' => 'Soğuk depoda kasalar içinde taze meyveler',
                'logistics.webp' => 'Soğuk zincir lojistik deposunda yükleme rampaları',
                'meat.webp' => 'Soğutulan et işleme alanı',
                'dairy.webp' => 'Süt şişelerinin dolum hattı',
                default => trim($title.' '.($meta['subtitle'] ?? '')),
            };
        }

        return compact('type', 'slug', 'title', 'sort_order', 'excerpt', 'body', 'meta') + [
            'cover_path' => $cover === null ? null : 'site/images/'.$cover,
            'locale' => 'tr',
            'status' => 'published',
        ];
    }
}
