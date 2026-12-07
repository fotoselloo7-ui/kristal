@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="Sayfa konumu"><a href="{{ $site->link('/') }}">Anasayfa</a></nav>
        <h1>{{ $title }}</h1>
        <p class="prose">{{ $description }}</p>
        </header>
        <div class="contact-grid">
        <div class="form-contact page-panel">
            <h2>İletişim Bilgileri</h2>
            @foreach(['phone', 'mobile'] as $field)
                @if($number = $site->setting($field))
                    <p><x-site-icon name="phone" /> <a href="tel:{{ $site->telephone($number) }}">{{ $number }}</a></p>
                @endif
            @endforeach
            @if($email = $site->setting('email'))
                <p><x-site-icon name="mail" /> <a href="mailto:{{ $email }}">{{ $email }}</a></p>
            @endif
            @if($address = $site->setting('address'))<p><x-site-icon name="map-pin" /> {{ $address }}</p>@endif
            @if($whatsapp = $site->setting('whatsapp'))
                <p><x-site-icon name="message-circle" /> <a href="https://wa.me/{{ ltrim($site->telephone($whatsapp), '+') }}">WhatsApp</a></p>
            @endif
        </div>
        <div class="page-panel contact-panel">
        @if($site->preview)
            <p class="notice">Bu ön izlemede form gönderimi kapalıdır. Telefon bağlantılarını kullanarak iletişime geçebilirsiniz.</p>
        @else
            @if(session('inquiry_received'))<p class="notice" role="status">Mesajınız alındı.</p>@endif
            @if($errors->any())
                <div class="errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <h2>{{ $quote ? 'Projenizi Anlatın' : 'Mesaj Gönderin' }}</h2>
            <form class="inquiry-form" method="post" action="{{ $site->link($site->path) }}">
                @csrf
                <label>Ad soyad <input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required></label>
                <label>Firma <input name="company" autocomplete="organization" value="{{ old('company') }}" maxlength="150"></label>
                <label>E-posta <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="254" aria-describedby="contact-fields"></label>
                <label>Telefon <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="25" aria-describedby="contact-fields"></label>
                <p id="contact-fields" class="full">E-posta veya telefon alanlarından en az birini doldurun.</p>
                <label class="full">Konu <input name="subject" value="{{ old('subject') }}" maxlength="150"></label>
                <label class="full">Mesaj <textarea name="message" maxlength="3000" minlength="10" rows="5" required>{{ old('message') }}</textarea></label>
                <div class="honeypot" aria-hidden="true"><label>Web sitesi <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="full check"><input name="privacy" type="checkbox" value="1" @checked(old('privacy')) required> İletişim bilgilerimin talebime yanıt verilmesi amacıyla işleneceğini anladım.</label>
                <button class="button button-primary" type="submit">{{ $quote ? 'Teklif Talebini Gönder' : 'Mesajı Gönder' }} <x-site-icon name="arrow-right" /></button>
            </form>
        @endif
        </div>
        </div>
    </div>
</div>
@endsection
