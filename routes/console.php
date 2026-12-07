<?php
use App\Models\User;
use App\Http\Controllers\SiteController;
use App\Support\Site;
use App\Support\DatabaseBackup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
Artisan::command('kristal:admin', function () {
    $data = ['name'=>$this->ask('Yönetici adı'), 'email'=>$this->ask('E-posta'), 'password'=>$this->secret('En az 12 karakter parola')];
    $validator = Validator::make($data, ['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>['required',Password::min(12)]]);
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

    $write = function (string $path, \Illuminate\Contracts\View\View $view) use ($docs): void {
        $directory = rtrim($docs.$path, '/');
        File::ensureDirectoryExists($directory);
        $html = str_replace("\r\n", "\n", $view->render());
        File::replace($directory.'/index.html', rtrim(preg_replace('/[ \t]+$/m', '', $html))."\n");
    };
    $demo = new Site(preview: true);
    $write('/', SiteController::homeView($demo));
    foreach (config('kristal.collections') as $type => [$slug]) {
        $path = '/'.$slug;
        $write($path, SiteController::collectionView(new Site(preview: true, path: $path), $type));
        foreach ($demo->records($type) as $record) {
            $detail = $demo->recordPath($record);
            $write($detail, SiteController::detailView(new Site(preview: true, path: $detail), $record));
        }
        foreach ($demo->records($type.'-category') as $category) {
            $detail = $demo->recordPath($category);
            $write($detail, SiteController::collectionView(new Site(preview: true, path: $detail), $type, $category->slug));
        }
    }
    foreach (['/iletisim', '/teklif'] as $path) {
        $write($path, SiteController::contactView(new Site(preview: true, path: $path)));
    }
    $write('/site-haritasi', SiteController::directoryView(new Site(preview: true, path: '/site-haritasi')));
    $this->info('Statik ön izleme güncellendi.');
    return 0;
})->purpose('Kamuya açık örnek içeriği GitHub Pages için dışa aktar');

Artisan::command('kristal:backup', function (DatabaseBackup $backup) {
    $this->info($backup->create());
})->purpose('MySQL veya MariaDB için özel bir SQL yedeği oluştur');
