<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\BackupDownloadController;
use App\Http\Controllers\GoogleReviewsController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\LocalizedSiteController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SiteMetricsController;
use App\Http\Middleware\RequireSiteLicense;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::match(['get', 'post'], '/kurulum', InstallController::class)->middleware('throttle:8,1,kristal-install:');
Route::get('/onizleme/{content}', [SiteController::class, 'preview'])->name('content.preview');
Route::get('/admin/yedekler/indir/{file}', BackupDownloadController::class)
    ->where('file', 'kristal-(?:\d{8}-\d{6}-[a-z0-9]{8}\.sql|media-\d{8}-\d{6}-[a-z0-9]{8}\.zip)')->name('backups.download');

Route::middleware(RequireSiteLicense::class)->group(function (): void {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/site-haritasi', [SiteController::class, 'directory']);
    Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
    Route::get('/google-yorumlari', GoogleReviewsController::class)->name('site.reviews')->middleware('throttle:20,1,kristal-reviews:');
    Route::post('/site-metrics', SiteMetricsController::class)->name('site.metrics')->middleware('throttle:60,1,kristal-metrics:')->block(10, 10);

    foreach (['/iletisim' => 'message', '/teklif' => 'quote'] as $path => $kind) {
        Route::get($path, [SiteController::class, 'contact']);
        Route::post($path, [InquiryController::class, 'store'])->defaults('kind', $kind)->middleware('throttle:5,10,kristal-inquiry:');
    }

    Route::get('/destek', [SiteController::class, 'support']);
    Route::post('/destek', [InquiryController::class, 'store'])->defaults('kind', 'support')->middleware('throttle:5,10,kristal-inquiry:');

    foreach (config('kristal.collections') as $type => [$path]) {
        Route::get('/'.$path, [SiteController::class, 'collection'])->defaults('kind', $type);
        if (in_array($type, ['service', 'product'], true)) {
            Route::get('/'.$path.'/kategori/{category}', [SiteController::class, 'collection'])->defaults('kind', $type);
        }
        Route::get('/'.$path.'/{slug}', [SiteController::class, 'detail'])->defaults('kind', $type);
    }
    Route::get('/{locale}/{localizedPath?}', LocalizedSiteController::class)->where(['locale' => '[a-z]{2}', 'localizedPath' => '[a-z0-9/-]+']);
    Route::post('/{locale}/{localizedPath}', LocalizedSiteController::class)
        ->where(['locale' => '[a-z]{2}', 'localizedPath' => '[a-z0-9-]+'])->middleware('throttle:5,10,kristal-inquiry:');
});

Route::fallback(fn () => abort(404));
