@extends('layouts.subpage')
@section('page')
<div class="page-content">
    <div class="container">
        <header class="page-heading">
        <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}"><a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a></nav>
        <h1>{{ $title }}</h1>
        <p class="prose">{{ $description }}</p>
        </header>
        <div class="contact-grid">
        <div class="form-contact page-panel">
            <h2>{{ $site->text('footer_contact') }}</h2>
            @include('site.contact-links')
        </div>
        <div class="page-panel contact-panel">
        @if($site->preview)
            <p class="notice">Bu ön izlemede form gönderimi kapalıdır. Telefon bağlantılarını kullanarak iletişime geçebilirsiniz.</p>
        @else
            @if($reference = session('inquiry_received'))<p class="notice notice-success" role="status">Destek talebiniz alındı.@if(is_string($reference)) Talep numaranız: <strong>{{ $reference }}</strong>@endif</p>@endif
            @if($errors->any())
                <div class="errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <h2>Destek Talebi Oluşturun</h2>
            <form class="inquiry-form" method="post" action="{{ $site->link('/destek') }}" data-quote-form>
                @csrf
                <label>{{ $site->text('name') }} <input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required></label>
                <label>{{ $site->text('company') }} <input name="company" autocomplete="organization" value="{{ old('company') }}" maxlength="150"></label>
                <label>{{ $site->text('email') }} <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="254" aria-describedby="support-email" required></label>
                <label>{{ $site->text('phone') }} <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="25"></label>
                <p id="support-email" class="full">Yanıtımız bu e-posta adresine gönderilir.</p>
                <label class="full">{{ $site->text('subject') }} <input name="subject" value="{{ old('subject') }}" maxlength="150" required></label>
                <label class="full">Arıza veya talebiniz <textarea name="message" maxlength="3000" minlength="10" rows="6" required>{{ old('message') }}</textarea></label>
                <div class="honeypot" aria-hidden="true"><label>{{ $site->text('website') }} <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="full check"><input name="privacy" type="checkbox" value="1" @checked(old('privacy')) required> {{ $site->text('privacy') }}</label>
                <span class="quote-help full" role="status" hidden data-quote-progress>{{ $site->text('quote_sending') }}</span>
                <button class="button button-primary" type="submit">Destek Talebini Gönder <x-site-icon name="arrow-right" /></button>
            </form>
        @endif
        </div>
        </div>
    </div>
</div>
@endsection
