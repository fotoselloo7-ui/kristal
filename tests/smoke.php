<?php

declare(strict_types=1);

use App\Http\Controllers\SiteController;
use App\Filament\Pages\BrandSettings;
use App\Models\Content;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\SiteRedirect;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Site;
use App\Support\BrandAppearance;
use Database\Seeders\KristalPages;
use App\Support\SiteSeo;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Support\SiteLanguages;
use App\Support\NetveraClient;
use App\Support\NetveraLicense;
use App\Support\MediaOptimizer;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Validation\ValidationException;

foreach ([
    'APP_ENV' => 'testing',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_CONFIG_CACHE' => sys_get_temp_dir().'/kristal-test-'.bin2hex(random_bytes(12)).'.php',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'SESSION_DRIVER' => 'array',
    'CACHE_STORE' => 'array',
    'MAIL_MAILER' => 'array',
] as $name => $value) {
    $_SERVER[$name] = $_ENV[$name] = $value;
}

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(ConsoleKernel::class)->bootstrap();
set_exception_handler(function (Throwable $failure): void {
    fwrite(STDERR, $failure->getMessage().PHP_EOL);
    exit(1);
});

function check(bool $test, string $label): void
{
    if (! $test) {
        throw new RuntimeException($label);
    }

    echo 'OK '.$label.PHP_EOL;
}

check(DB::connection()->getDriverName() === 'sqlite' && DB::connection()->getDatabaseName() === ':memory:', 'Isolated in-memory test database');
check(Artisan::call('migrate', ['--seed' => true]) === 0, 'Migrations and sample content seed');

// Catalogue split: an older installation gets the new products and keeps its panel edits.
Content::where('type', 'product')->where('slug', 'soguk-oda-kapilari')->delete();
$panel = Content::where(['type' => 'product', 'slug' => 'soguk-oda-panelleri', 'locale' => 'tr'])->firstOrFail();
$panel->update(['body' => 'Panelde yazılan metin', 'sort_order' => 3, 'cover_path' => 'site/images/panels.webp',
    'meta' => array_replace($panel->meta, ['subtitle' => 've Kapıları'])]);
check(Artisan::call('kristal:products-import') === 0
    && Content::where(['type' => 'product', 'slug' => 'soguk-oda-kapilari', 'status' => 'published'])->exists()
    && $panel->fresh()->body === 'Panelde yazılan metin' && ($panel->fresh()->meta['subtitle'] ?? null) === null
    && $panel->fresh()->cover_path === 'site/images/product-panel.webp', 'Product import separates doors and keeps edited panel text');
check(KristalPages::addProducts() === [], 'Repeated product import changes nothing');

// Devices get their own menu and door types become sub tabs, without losing panel copy.
Content::where('type', 'product')->whereIn('slug', ['carpma-kapi', 'surgulu-kapi', 'flap-kapi'])->delete();
Content::where('type', 'menu')->where('slug', 'cihazlar')->delete();
$devices = Content::where(['type' => 'product-category', 'slug' => 'sogutma-ekipmanlari'])->firstOrFail();
$devices->update(['title' => 'Soğutma Ekipmanları', 'meta' => []]);
$doors = Content::where(['type' => 'product', 'slug' => 'soguk-oda-kapilari', 'locale' => 'tr'])->firstOrFail();
$doors->update(['meta' => array_replace($doors->meta, ['blocks' => [['heading' => 'Menteşeli Soğuk Oda Kapıları', 'text' => '• Panel metni • İkinci madde']]])]);
check(Artisan::call('kristal:sections-import') === 0 && $devices->fresh()->title === 'Cihazlar'
    && Content::where(['type' => 'menu', 'slug' => 'cihazlar'])->exists()
    && Content::where(['type' => 'product', 'slug' => 'carpma-kapi'])->firstOrFail()->meta['blocks'][0]['text'] === '• Panel metni • İkinci madde'
    && ! str_contains(json_encode($doors->fresh()->meta['blocks']), 'Panel metni'), 'Section import adds devices menu and moves the hinged door copy to its tab');
check(KristalPages::addSections() === [], 'Repeated section import changes nothing');
$bullets = view('site.blog-text', ['copy' => "Özellikler: • Birinci • <b>İkinci</b>\n\nDüz satır\nalt satır"])->render();
check(substr_count($bullets, '<li>') === 2 && str_contains($bullets, '<p>Özellikler:</p>') && ! str_contains($bullets, '<b>')
    && str_contains($bullets, "Düz satır<br />"), 'Panel bullets and line breaks are shown one under another, escaped');
$tableHtml = view('site.section-table', ['site' => new Site(path: '/'), 'table' => ['header' => ['item' => 'Ölçüt', 'method' => 'Neden', 'check' => 'Bilgi'], 'rows' => [['item' => 'a', 'method' => 'b', 'check' => 'c']]]])->render();
check(str_contains($tableHtml, 'data-label="Neden"') && str_contains($tableHtml, 'data-label="Bilgi"'), 'Phone table rows carry their column names');

$published = Content::where('slug', 'endustriyel-sogutma')->firstOrFail();
$published->update(['title' => 'Test Soğutma']);
check(Artisan::call('db:seed') === 0 && $published->fresh()->title === 'Test Soğutma', 'Repeated seeding preserves edited content');
$draft = Content::create(['type' => 'post', 'slug' => 'sakli', 'title' => 'Kamuya açılmayan kayıt', 'status' => 'draft']);
Content::create(['type' => 'post', 'slug' => 'ileride', 'title' => 'Planlı kayıt', 'status' => 'published', 'published_at' => now()->addDay()]);
SiteRedirect::create(['source' => '/eski-sayfa', 'destination' => '/hizmetler/endustriyel-sogutma']);
SiteRedirect::create(['source' => '/gecersiz-sayfa', 'destination' => '/bulunmayan-sayfa']);

$http = $app->make(HttpKernel::class);
foreach ([
    '/' => 200,
    '/hizmetler/kategori/soguk-depolama' => 200,
    '/hizmetler/endustriyel-sogutma' => 200,
    '/blog/sakli' => 404,
    '/blog/ileride' => 404,
    '/eski-sayfa' => 301,
    '/gecersiz-sayfa' => 404,
    '/onizleme/'.$draft->id => 403,
    '/sitemap.xml' => 200,
] as $path => $expected) {
    $request = Request::create($path);
    $response = $http->handle($request);
    $http->terminate($request, $response);
    check($response->getStatusCode() === $expected, $expected.' '.$path);
    if ($path === '/sitemap.xml') {
        $xml = simplexml_load_string($response->getContent());
        check($xml !== false && ! str_contains($response->getContent(), '/blog/sakli'), 'XML sitemap excludes drafts');
    }
}

$admin = new User();
$admin->is_admin = true;
$editor = new User(['cms_role' => 'editor']);
$viewer = new User(['cms_role' => 'viewer']);
check($admin->can('viewAny', Inquiry::class) && ! $editor->can('viewAny', Inquiry::class), 'Inquiries are restricted to administrators');
check($editor->can('update', $draft) && ! $viewer->can('update', $draft), 'Only editors and administrators can edit content');
check($editor->getAppAuthenticationSecret() === null, 'Existing users can start without an enrolled authenticator');

$demo = SiteController::homeView(new Site(preview: true))->render();
check(str_contains($demo, 'noindex,nofollow') && ! str_contains($demo, 'Test Soğutma') && ! str_contains($demo, $draft->title), 'Static preview is independent of the live database');
$quoteDemo = SiteController::contactView(new Site(preview: true, path: '/teklif'))->render();
check(str_contains($quoteDemo, 'name="attachments[]"') && str_contains($quoteDemo, '<fieldset disabled')
    && ! str_contains($quoteDemo, 'name="_token"') && ! str_contains($quoteDemo, 'data-quote-form'), 'Quote preview includes disabled fields and no submission target');
check(str_contains($demo, 'id="bilgi-merkezi"') && str_contains($demo, 'Tüm Blog Yazılarını İncele')
    && substr_count($demo, 'class="blog-card"') === 3, 'Homepage preview displays three editorial blog posts');
check(str_contains(SiteController::homeView(new Site)->render(), 'Bu bölümde henüz yayımlanmış içerik bulunmuyor.'),
    'Homepage displays the blog section while no posts are published');
$blogSection = Content::where(['type' => 'section', 'slug' => 'blog', 'locale' => 'tr'])->firstOrFail();
$blogPosts = collect(range(1, 4))->map(fn (int $index) => Content::create([
    'type' => 'post', 'slug' => 'blog-siralama-'.$index, 'title' => 'Blog sıralama yazısı '.$index,
    'status' => 'published', 'published_at' => now()->subDays(5 - $index),
]));
$blogSection->update(['meta' => array_replace($blogSection->meta, ['post_limit' => 2])]);
$homeWithBlog = SiteController::homeView(new Site)->render();
check(str_contains($homeWithBlog, 'id="bilgi-merkezi"') && str_contains($homeWithBlog, 'Blog sıralama yazısı 4')
    && str_contains($homeWithBlog, 'Blog sıralama yazısı 3') && ! str_contains($homeWithBlog, 'Blog sıralama yazısı 2'),
    'Homepage blog respects its configured limit and uses the newest published posts');
$blogSection->update(['status' => 'draft']);
check(! str_contains(SiteController::homeView(new Site)->render(), 'id="bilgi-merkezi"'), 'Homepage blog honors section visibility');
$blogSection->update(['status' => 'published', 'meta' => array_replace($blogSection->meta, ['post_limit' => 3])]);
$blogPosts->each->delete();

Auth::setUser($editor);
check(! BrandSettings::canAccess(), 'Brand settings are unavailable to editors');
Auth::setUser($admin);
check(BrandSettings::canAccess(), 'Administrators can manage brand settings');
Auth::forgetGuards();

Storage::fake('public');
$customHeader = 'cms/branding/header_logo/brand-test.webp';
Storage::disk('public')->put($customHeader, file_get_contents(public_path('site/images/logo.webp')));
SiteSetting::create(['key' => BrandAppearance::SETTING_KEY, 'value' => [
    'header_logo' => $customHeader,
    'footer_logo' => $customHeader,
    'header_background' => '#f5f5f5',
    'accent' => 'red;display:none',
    'header_logo_mobile_width' => 146,
    'header_logo_desktop_height' => 9999,
]]);
$liveBrand = new Site();
$styles = $liveBrand->appearance->siteCss();
check(str_contains($styles, '--brand-header-background:#f5f5f5') && str_contains($styles, '--brand-header-text:#071019')
    && str_contains($styles, '--brand-header-logo-mobile-width:146px'), 'Validated brand colors, foreground contrast and responsive sizes');
check(! str_contains($styles, 'display:none') && ! str_contains($styles, '9999'), 'Malformed stored CSS values are ignored');
check($liveBrand->appearance->customImage('header_logo') !== null && $liveBrand->appearance->customImage('footer_logo') === null, 'Brand assets stay in their assigned upload field');
$demoAfterBrandChange = SiteController::homeView(new Site(preview: true))->render();
check($demoAfterBrandChange === $demo, 'Private brand settings never appear in the exported preview');

$perform = function (string $path) use ($http) {
    $request = Request::create($path);
    $response = $http->handle($request);
    $http->terminate($request, $response);

    return $response;
};
$asset = MediaAsset::create(['title' => 'Kapak', 'file_path' => 'cms/library/cover.webp', 'alt_text' => 'Kütüphane alternatif metni']);
MediaAsset::create(['title' => 'Belge', 'file_path' => 'cms/library/belge.pdf']);
check(MediaAsset::imageOptions() === [$asset->id => 'Kapak'], 'Library image picker filters out PDFs');
Storage::disk('public')->put($asset->file_path, 'old file');
$draft->update(['meta' => ['library_cover' => $asset->id, 'gallery' => [['media_id' => $asset->id]]]]);
check($asset->isInUse() && ! $editor->can('delete', $asset), 'Draft and gallery references protect library media');
try {
    $asset->delete();
    check(false, 'Deleting an in-use file must fail');
} catch (ValidationException) {
    check($asset->fresh() !== null && Storage::disk('public')->exists($asset->file_path), 'In-use delete does not remove the asset or its file');
}
$newFile = 'cms/library/replacement.webp';
Storage::disk('public')->put($newFile, 'replacement');
$oldFile = $asset->file_path;
$asset->update(['file_path' => $newFile]);
$site = new Site();
check(str_ends_with($site->cover($draft), $newFile) && $site->coverAlt($draft) === $asset->alt_text
    && ! Storage::disk('public')->exists($oldFile), 'Replacing a media file preserves the library reference and ALT');
$draft->update(['meta' => []]);
$asset->delete();
check(! Storage::disk('public')->exists($newFile), 'Unreferenced library media and file can be deleted');
Storage::fake('tmp-for-tests');
$temporary = FileUploadConfiguration::directory();
Storage::disk('tmp-for-tests')->put($temporary.'/fixture.webp', file_get_contents(public_path('site/images/unit.webp')));
$webp = MediaOptimizer::store(new TemporaryUploadedFile('fixture.webp', 'tmp-for-tests'));
check(getimagesize(Storage::disk('public')->path($webp))['mime'] === 'image/webp', 'Media pipeline produces a valid WebP image');
$blogCover = MediaOptimizer::storeBlogCover(new TemporaryUploadedFile('fixture.webp', 'tmp-for-tests'));
check(MediaOptimizer::isBlogCover(Storage::disk('public')->path($blogCover)), 'Blog cover is optimized to 1280 by 720 WebP');
Storage::disk('tmp-for-tests')->put($temporary.'/renamed.jpg', '<html>Unsupported content with an image extension</html>');
try {
    MediaOptimizer::store(new TemporaryUploadedFile('renamed.jpg', 'tmp-for-tests'));
    check(false, 'A fake extension must be rejected');
} catch (ValidationException) {
    check(true, 'Media pipeline rejects an invalid image body despite a JPG extension');
}

SiteSetting::updateOrCreate(['key' => 'seo_pages'], ['value' => ['/iletisim' => [
    'seo_title' => 'İletişim SEO testi', 'seo_description' => 'Özel açıklama',
    'canonical' => '/teklif', 'noindex' => true,
]]]);
$contact = $perform('/iletisim')->getContent();
check(str_contains($contact, 'İletişim SEO testi') && str_contains($contact, 'Özel açıklama')
    && str_contains($contact, 'rel="canonical" href="http://localhost/teklif"')
    && str_contains($contact, 'noindex,nofollow'), 'Fixed-page metadata, canonical and noindex render independently');
check(! SiteSeo::validCanonical('//example.test') && ! SiteSeo::validCanonical('/teklif#icerik'), 'Canonical validation rejects external and fragment URLs');
check(! str_contains($perform('/sitemap.xml')->getContent(), '/iletisim'), 'Noindex page excluded from sitemap');
$published->update(['slug' => 'yeni-sogutma']);
check($perform('/hizmetler/endustriyel-sogutma')->headers->get('Location') === 'http://localhost/hizmetler/yeni-sogutma'
    && $perform('/eski-sayfa')->headers->get('Location') === 'http://localhost/hizmetler/yeni-sogutma', 'Slug edits create a 301 and update previous destinations');
$category = Content::where('type', 'service-category')->where('slug', 'soguk-depolama')->firstOrFail();
$category->update(['slug' => 'soguk-depo']);
check(($published->fresh()->meta['category'] ?? null) === 'soguk-depo'
    && $perform('/hizmetler/kategori/soguk-depolama')->getStatusCode() === 301, 'Category slug edit preserves membership and creates 301');
$ld = $perform('/hizmetler/yeni-sogutma')->getContent();
preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $ld, $match);
check(isset($match[1]) && json_decode($match[1], true)['@type'] === 'Service', 'Service JSON-LD is valid');
check(str_contains($perform('/robots.txt')->getContent(), 'Sitemap: http://localhost/sitemap.xml'), 'robots.txt advertises the sitemap');
foreach ([
    '/hizli-sogutma-soklama-odalari' => '/hizmetler/soklama',
    '/lojistik-amacli-soguk-odalar' => '/uygulamalar/soguk-zincir',
    '/yas-meyve-sebze-muhafaza-odasi' => '/uygulamalar/gida-tarim-depolama',
] as $source => $destination) {
    $response = $perform($source);
    check($response->getStatusCode() === 301 && $response->headers->get('Location') === 'http://localhost'.$destination,
        'Legacy content redirects to an equivalent page '.$source);
}
check(str_contains($perform('/projeler')->getContent(), 'content="noindex,nofollow"')
    && ! str_contains($perform('/sitemap.xml')->getContent(), '/projeler'), 'Empty collections are excluded from indexing');
$collection = $perform('/urunler')->getContent();
check(str_contains($collection, 'BreadcrumbList') && str_contains($collection, 'Soğuk oda panelleri, soğuk oda kapıları')
    && ! str_contains($collection, 'content="noindex,nofollow"'), 'Published collection has descriptive metadata and structured breadcrumbs');
check($perform('/kurulum')->getStatusCode() === 404, 'Web installer disabled by default');

check($perform('/en/services')->getStatusCode() === 404, 'Foreign locale starts unpublished');
$localeSettings = SiteSetting::create(['key' => SiteLanguages::SETTING, 'value' => [
    'en' => ['enabled' => true, 'forms' => true],
    'de' => ['enabled' => true],
    'ru' => ['enabled' => true],
]]);
foreach (['en' => 'cooling-check', 'de' => 'kaelte-test', 'ru' => 'test-ohlazhdeniya'] as $locale => $slug) {
    Content::create([
        'type' => 'service', 'locale' => $locale, 'slug' => $slug, 'title' => '<script>Fixture content</script>',
        'meta' => ['translation_of' => $published->id], 'status' => 'published',
    ]);
}
Content::create(['type' => 'post', 'locale' => 'en', 'slug' => 'hidden-translation', 'title' => 'Hidden draft', 'status' => 'draft']);
check($perform('/en')->getStatusCode() === 404, 'Untranslated foreign homepage returns 404');
check($perform('/en/blog/hidden-translation')->getStatusCode() === 404, 'Draft foreign detail is hidden');
$localizedPaths = ['/en/services/cooling-check', '/de/leistungen/kaelte-test', '/ru/uslugi/test-ohlazhdeniya'];
foreach ($localizedPaths as $path) {
    $response = $perform($path);
    $html = $response->getContent();
    $locale = substr($path, 1, 2);
    check($response->getStatusCode() === 200 && str_contains($html, '<html lang="'.$locale.'">')
        && str_contains($html, 'rel="canonical" href="http://localhost'.$path.'"')
        && str_contains($html, 'hreflang="tr" href="http://localhost/hizmetler/yeni-sogutma"')
        && ! str_contains($html, '<script>Fixture content</script>')
        && str_contains($html, '&lt;script&gt;Fixture content&lt;/script&gt;'), 'Localized detail, hreflang, canonical and Blade escaping '.$path);
}
$sitemap = $perform('/sitemap.xml')->getContent();
check(simplexml_load_string($sitemap) !== false && str_contains($sitemap, 'xhtml:link rel="alternate" hreflang="de"')
    && str_contains($sitemap, '/ru/uslugi/test-ohlazhdeniya') && ! str_contains($sitemap, 'hidden-translation'), 'Sitemap contains public translations and matching alternate links');
check(str_contains($perform('/en/contact')->getContent(), 'Full name') && $perform('/de/kontakt')->getStatusCode() === 404,
    'Localized form labels require a published form translation');
$translated = Content::where('slug', 'cooling-check')->firstOrFail();
$translated->update(['slug' => 'cooling-new', 'meta' => ['translation_of' => $published->id, 'canonical' => '/en/services/cooling-new']]);
check($perform('/en/services/cooling-check')->headers->get('Location') === 'http://localhost/en/services/cooling-new'
    && str_contains($perform('/en/services/cooling-new')->getContent(), 'href="http://localhost/en/services/cooling-new"'),
    'Localized URL edits keep 301 and support an explicit translated canonical');
$localeSettings->update(['value' => ['en' => ['enabled' => false]]]);
check($perform('/en/services/cooling-new')->getStatusCode() === 404
    && ! str_contains($perform('/sitemap.xml')->getContent(), '/en/services/'), 'Disabling a language hides its pages and sitemap URLs');
check(SiteController::homeView(new Site(preview: true))->render() === $demo, 'Static preview ignores live translations');

$license = app(NetveraLicense::class);
$network = [];
$reply = ['license_status' => 'active', 'license_type' => 'Lifetime'];
$httpStatus = 200;
Http::preventStrayRequests();
Http::fake([NetveraClient::BASE.'*' => function ($request) use (&$network, &$reply, &$httpStatus) {
    $network[] = [$request->url(), $request['domain'], $request['install_id']];

    return Http::response($reply, $httpStatus);
}]);
check($license->activate('FIXTURE-KEY-ONLY') === 'product_unconfirmed' && $network === [], 'Missing product code sends no live request');
config(['kristal.license_product' => 'fixture-mock-product', 'app.url' => 'http://localhost']);
check($license->activate('FIXTURE-KEY-ONLY') === 'active' && $network[0][0] === NetveraClient::BASE.'activate'
    && $network[0][1] === 'localhost' && strlen($network[0][2]) === 32, 'Mock activation binds a unique installation and domain');
$stored = SiteSetting::where('key', 'netvera_license')->value('value');
check(! str_contains(json_encode($stored), 'FIXTURE-KEY-ONLY') && $license->details()['kind'] === 'lifetime', 'Mock key is encrypted and lifetime is recorded');
check($license->check() === 'active' && count($network) === 1, 'Verification cache does not call the mock again within 24 hours');
config(['app.url' => 'https://www.localhost']);
$app->instance('env', 'production');
$indexable = $perform('/hizmetler');
check($indexable->getStatusCode() === 200
    && str_contains($indexable->getContent(), 'rel="canonical" href="https://www.localhost/hizmetler"')
    && ! str_contains($indexable->getContent(), 'noindex,nofollow')
    && str_contains($perform('/sitemap.xml')->getContent(), '<loc>https://www.localhost/hizmetler</loc>'),
    'Licensed production uses the configured canonical origin and exposes indexable pages');
$app->instance('env', 'testing');
config(['app.url' => 'http://localhost']);
$reply = ['license_status' => 'revoked'];
$httpStatus = 403;
check($license->check(force: true) === 'revoked', 'Explicit revocation is applied');
$reply = [];
$httpStatus = 503;
check($license->check(force: true) === 'unreachable' && $license->details()['status'] !== 'grace', 'An outage cannot restore an explicitly revoked license');
check($perform('/')->getStatusCode() === 503 && $perform('/admin/login')->getStatusCode() === 200,
    'Rejected license gates the public site while leaving the login screen available');
$reply = ['license_status' => 'active', 'license_type' => 'term', 'expires_at' => now()->addDays(10)->toIso8601String()];
$httpStatus = 200;
check($license->activate('FIXTURE-KEY-ONLY') === 'active' && $license->details()['kind'] === 'term', 'Mock limited license records expiry');
$reply = [];
$httpStatus = 503;
check($license->check(force: true) === 'grace' && $network[0][2] === $network[count($network) - 1][2], 'Outage tolerance uses the verified installation');
\Illuminate\Support\Carbon::setTestNow(now()->addHours(72));
check($license->details()['status'] === 'unreachable' && $license->check(force: true) === 'unreachable', 'Outage tolerance ends after 72 hours');
\Illuminate\Support\Carbon::setTestNow();
$reply = ['success' => true, 'license_status' => 'active', 'license' => ['type' => 'lifetime', 'expires_at' => null]];
$httpStatus = 200;
check($license->activate('FIXTURE-KEY-ONLY') === 'active' && $license->details()['kind'] === 'lifetime', 'Nested license details are read');
$reply = ['success' => true];
check($license->deactivate() === 'deactivated' && ! $license->details()['hasKey'], 'Confirmed mock deactivation clears the secret');
config(['kristal.license_product' => null]);
$app->instance('env', 'production');
check($perform('/')->getStatusCode() === 503 && $perform('/admin/login')->getStatusCode() === 200,
    'Production does not expose an unconfigured site and preserves admin recovery');
$app->instance('env', 'testing');

// Ready translations: complete records are added once, incomplete ones wait, panel edits stay.
$menu = Content::create(['type' => 'menu', 'locale' => 'tr', 'slug' => 'ceviri-denemesi', 'title' => 'Anasayfa',
    'meta' => ['link' => '/', 'alt' => 'Avantajlar', 'og_title' => 'Anasayfa'], 'status' => 'published']);
Content::create(['type' => 'menu', 'locale' => 'tr', 'slug' => 'cevirisiz-deneme', 'title' => 'Bu cümlenin çevirisi yok', 'status' => 'published']);
SiteSetting::updateOrCreate(['key' => SiteLanguages::SETTING], ['value' => ['de' => ['description' => 'Panelde yazıldı']]]);
$linked = Content::create(['type' => 'menu', 'locale' => 'tr', 'slug' => 'ceviri-baglantili', 'title' => 'Anasayfa',
    'meta' => ['related' => [$menu->id]], 'status' => 'published']);
SiteSetting::updateOrCreate(['key' => 'seo_pages'], ['value' => ['/' => ['seo_title' => 'Anasayfa', 'seo_description' => 'Avantajlar']]]);
check(Artisan::call('kristal:translate') === 0, 'Translation command runs');
$english = fn (string $slug) => Content::where(['type' => 'menu', 'locale' => 'en', 'slug' => $slug])->firstOrFail();
check($english('ceviri-baglantili')->meta['related'] === [$english('ceviri-denemesi')->id], 'Related links point to the copy in the same language');
$copy = Content::where(['type' => 'menu', 'locale' => 'en', 'slug' => 'ceviri-denemesi'])->first();
check($copy && $copy->title === 'Home' && $copy->meta === ['translation_of' => $menu->id, 'link' => '/', 'alt' => 'Advantages'],
    'A complete record is translated with its links kept and search wording dropped');
check(! Content::where('slug', 'cevirisiz-deneme')->where('locale', '!=', 'tr')->exists(), 'A record with a missing sentence is skipped');
check(! SiteLanguages::all()['en']['enabled'], 'Languages stay closed without the switch');
$copy->update(['title' => 'Start page']);
check(Artisan::call('kristal:translate', ['--enable' => true]) === 0 && $copy->fresh()->title === 'Start page'
    && Content::where(['type' => 'menu', 'slug' => 'ceviri-denemesi'])->count() === 5, 'A repeat run keeps edits and adds no duplicates');
check(SiteSetting::where('key', 'seo_pages_en')->value('value')['/'] === ['seo_title' => 'Home', 'seo_description' => 'Advantages'],
    'The home page search title and description are translated');
$opened = SiteLanguages::all();
check($opened['en']['enabled'] && $opened['ar']['forms'] && $opened['de']['description'] === 'Panelde yazıldı',
    'The switch opens the languages and keeps a description typed in the panel');
