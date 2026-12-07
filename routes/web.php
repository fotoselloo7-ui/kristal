<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\BackupDownloadController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/site-haritasi', [SiteController::class, 'directory']);
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);
Route::match(['get', 'post'], '/kurulum', InstallController::class)->middleware('throttle:8,1');
Route::get('/onizleme/{content}', [SiteController::class, 'preview'])->name('content.preview');
Route::get('/admin/yedekler/indir/{file}', BackupDownloadController::class)
    ->where('file', 'kristal-(?:\d{8}-\d{6}-[a-z0-9]{8}\.sql|media-\d{8}-\d{6}-[a-z0-9]{8}\.zip)')->name('backups.download');

foreach (['/iletisim' => 'message', '/teklif' => 'quote'] as $path => $kind) {
    Route::get($path, [SiteController::class, 'contact']);
    Route::post($path, [InquiryController::class, 'store'])->defaults('kind', $kind)->middleware('throttle:5,10');
}

foreach (config('kristal.collections') as $type => [$path]) {
    Route::get('/'.$path, [SiteController::class, 'collection'])->defaults('kind', $type);
    if (in_array($type, ['service', 'product'], true)) {
        Route::get('/'.$path.'/kategori/{category}', [SiteController::class, 'collection'])->defaults('kind', $type);
    }
    Route::get('/'.$path.'/{slug}', [SiteController::class, 'detail'])->defaults('kind', $type);
}

Route::fallback(fn () => abort(404));
