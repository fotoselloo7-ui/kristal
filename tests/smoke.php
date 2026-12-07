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
use App\Support\SiteSeo;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

SiteSetting::create(['key' => 'seo_pages', 'value' => ['/iletisim' => [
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
check($perform('/kurulum')->getStatusCode() === 404, 'Web installer disabled by default');
