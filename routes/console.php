<?php
use App\Models\User;
use App\Http\Controllers\SiteController;
use App\Support\Site;
use App\Support\DatabaseBackup;
use App\Support\CpanelPackage;
use App\Support\MediaBackup;
use App\Support\NetveraLicense;
use Database\Seeders\KristalBlog;
use Database\Seeders\KristalPages;
use Database\Seeders\KristalTranslations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
Artisan::command('kristal:admin {--name= : Yönetici adı} {--email= : Giriş e-postası}', function () {
    $data = ['name'=>$this->option('name') ?: $this->ask('Yönetici adı'), 'email'=>$this->option('email') ?: $this->ask('E-posta'),
        'password'=>$this->secret('En az 12 karakter parola (yazarken görünmez)'), 'password_confirmation'=>$this->secret('Parolayı tekrar yazın')];
    $validator = Validator::make($data, ['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>['required','max:72','confirmed',Password::min(12)]]);
    if ($validator->fails()) { foreach ($validator->errors()->all() as $error) $this->error($error); return 1; }
    $user = new User($data); $user->is_admin = true; $user->save();
    $this->info('Yönetici oluşturuldu. /admin üzerinden giriş yapın.');
    return 0;
})->purpose('İlk yetkili yöneticiyi güvenle oluştur');
Artisan::command('kristal:preview', function () {
    $docs = base_path('docs');
    File::ensureDirectoryExists($docs);
    if (! File::copyDirectory(public_path('site'), $docs.'/site')) {
        $this->error('Ön izleme dosyaları kopyalanamadı.');
        return 1;
    }

    $write = function (string $file, \Illuminate\Contracts\View\View $view): void {
        File::ensureDirectoryExists(dirname($file));
        $html = str_replace("\r\n", "\n", $view->render());
        File::replace($file, rtrim(preg_replace('/[ \t]+$/m', '', $html))."\n");
    };
    $index = fn (string $path): string => $docs.rtrim($path, '/').'/index.html';
    $demo = new Site(preview: true);
    $write($index('/'), SiteController::homeView($demo));
    foreach (config('kristal.collections') as $type => [$slug]) {
        $path = '/'.$slug;
        $write($index($path), SiteController::collectionView(new Site(preview: true, path: $path), $type));
        foreach ($demo->records($type) as $record) {
            $detail = $demo->recordPath($record);
            $write($index($detail), SiteController::detailView(new Site(preview: true, path: $detail), $record));
        }
        foreach ($demo->records($type.'-category') as $category) {
            $detail = $demo->recordPath($category);
            $write($index($detail), SiteController::collectionView(new Site(preview: true, path: $detail), $type, $category->slug));
        }
    }
    foreach (['/iletisim', '/teklif'] as $path) {
        $write($index($path), SiteController::contactView(new Site(preview: true, path: $path)));
    }
    $write($index('/destek'), SiteController::supportView(new Site(preview: true, path: '/destek')));
    $write($index('/site-haritasi'), SiteController::directoryView(new Site(preview: true, path: '/site-haritasi')));
    $write($docs.'/404.html', view('errors.404', ['site' => new Site(preview: true, path: '/404')]));
    $this->info('Statik ön izleme güncellendi.');
    return 0;
})->purpose('Kamuya açık örnek içeriği GitHub Pages için dışa aktar');

Artisan::command('kristal:blog-import {--publish-demo : Yalnız yerel/test ortamında yeni kayıtları yayımla}', function () {
    $count = KristalBlog::import((bool) $this->option('publish-demo'));
    $this->info($count.' yeni blog yazısı aktarıldı.');
})->purpose('Kristal Group blog yazılarını ve özgün görsellerini var olan kayıtları koruyarak aktar');

Artisan::command('kristal:products-import', function () {
    $changed = KristalPages::addProducts();
    foreach ($changed as $path) {
        $this->line('Güncellendi: '.$path);
    }
    $this->info(count($changed).' ürün kaydı eklendi veya güncellendi.');
})->purpose('Yeni ürünleri ekler ve soğuk oda kapılarını panellerden ayırır; panelde yapılan düzenlemeleri korur');

Artisan::command('kristal:sections-import', function () {
    $changed = KristalPages::addSections();
    foreach ($changed as $line) {
        $this->line('Güncellendi: '.$line);
    }
    $this->info(count($changed).' değişiklik yapıldı.');
})->purpose('Cihazlar menüsünü ve kapı alt sekmelerini ekler; panelde yazılan metin ve fotoğrafları taşır, silmez');

Artisan::command('kristal:content-import', function () {
    $result = KristalPages::import();
    foreach ($result['updated'] as $path) {
        $this->line('Güncellendi: '.$path);
    }
    foreach ($result['kept'] as $path) {
        $this->line('Zaten güncel veya panelde düzenlenmiş, değiştirilmedi: '.$path);
    }
    $this->info(count($result['updated']).' sayfa güncellendi, '.count($result['kept']).' sayfa korundu.');
})->purpose('Hizmet, ürün ve uygulama metinlerini düzenlenmemiş kayıtlara aktar');

Artisan::command('kristal:translate {--enable : Dilleri ziyaretçilere aç}', function () {
    $result = KristalTranslations::import((bool) $this->option('enable'));
    foreach (KristalTranslations::LOCALES as $locale) {
        $this->info($locale.': '.$result['created'][$locale].' yeni kayıt, '.$result['kept'][$locale].' var olan kayıt korundu.');
    }
    foreach ($result['missing'] as $line) {
        $this->line('Çevirisi eksik, atlandı: '.$line);
    }
})->purpose('Yayındaki Türkçe içeriği hazır çevirilerle diğer dillere ekler; var olan kayıtlara dokunmaz');

Artisan::command('kristal:backup', function (DatabaseBackup $backup) {
    $this->info($backup->create());
})->purpose('MySQL veya MariaDB için özel bir SQL yedeği oluştur');

Artisan::command('kristal:backup-media', function (MediaBackup $backup) {
    $this->info($backup->create());
})->purpose('Yüklenen medya dosyaları için özel bir ZIP yedeği oluştur');

Artisan::command('kristal:install-token', function () {
    $token = Str::random(48);
    $this->line('Tek kullanımlık kurulum kodu: '.$token);
    $this->line("KRISTAL_INSTALL_TOKEN_HASH='".Hash::make($token)."'");
})->purpose('İlk kurulum için rastgele bir erişim kodu ve özetini üret');

Artisan::command('kristal:license-check {--force}', function (NetveraLicense $license) {
    $status = $license->check((bool) $this->option('force'));
    $this->line($license->statusMessage());

    return in_array($status, ['active', 'grace', 'not_configured', 'product_unconfirmed'], true) ? 0 : 1;
})->purpose('Süresi gelen NetVera lisans kontrolünü çalıştır');

Schedule::command('kristal:license-check')->everyFifteenMinutes()->withoutOverlapping();

Artisan::command('kristal:package {--composer=composer : Composer çalıştırılabilir dosyası veya .phar yolu}', function (CpanelPackage $package) {
    $this->info($package->build((string) $this->option('composer'), fn (string $step) => $this->line($step)));
})->purpose('Üretim bağımlılıkları ve derlenmiş varlıklarla özel cPanel ZIP paketi hazırla');
