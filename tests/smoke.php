<?php

declare(strict_types=1);

use App\Http\Controllers\SiteController;
use App\Filament\Pages\BrandSettings;
use App\Models\Content;
use App\Models\Inquiry;
use App\Models\SiteRedirect;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Site;
use App\Support\BrandAppearance;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
