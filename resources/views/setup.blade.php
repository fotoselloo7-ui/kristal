<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Kristal Group Kurulumu</title>
    <style>
        body{font:1rem/1.55 system-ui,sans-serif;background:#081521;color:#edf5fa;margin:0;padding:24px}
        main{max-width:38rem;margin:auto}fieldset{display:grid;gap:12px;padding:18px;border:1px solid #375366}
        label{display:grid;gap:4px}input,button{font:inherit;padding:8px;border-radius:4px}button{background:#04c5e2;color:#061626;font-weight:bold}
        .errors{color:#ffbfbf}
    </style>
</head>
<body><main>
    <h1>Kristal Group Kurulumu</h1>
    <h2>Sunucu kontrolleri</h2>
    <ul>
        @foreach($checks as $label => $passed)
            <li>{{ $label }} · {{ $passed ? 'Hazır' : 'Eksik' }}</li>
        @endforeach
    </ul>
    @if(! in_array(false, $checks, true))
        @if($errors->any())
            <div class="errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="post" action="{{ url('/kurulum') }}">
            @csrf
            <fieldset>
                <legend>İlk yönetici hesabı</legend>
                <label>Tek kullanımlık kurulum kodu <input name="install_token" type="password" maxlength="128" required></label>
                <label>Ad soyad <input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required></label>
                <label>E-posta <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required></label>
                <label>Parola <input type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72" required></label>
                <label>Parola tekrar <input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" maxlength="72" required></label>
                <button type="submit">Kurulumu tamamla</button>
            </fieldset>
        </form>
    @endif
</main></body>
</html>
