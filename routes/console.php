<?php
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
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
    file_put_contents(base_path('docs/index.html'), view('home')->render());
    $this->info('Statik ön izleme güncellendi.');
})->purpose('Ana sayfayı GitHub Pages için dışa aktar');
