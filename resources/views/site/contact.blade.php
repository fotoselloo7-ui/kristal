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
            @if(session('inquiry_received'))<p class="notice" role="status">{{ $site->text('submitted') }}</p>@endif
            @if($errors->any())
                <div class="errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <h2>{{ $site->text($quote ? 'brief' : 'send_message') }}</h2>
            <form class="inquiry-form" method="post" action="{{ $site->link($site->path) }}">
                @csrf
                <label>{{ $site->text('name') }} <input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required></label>
                <label>{{ $site->text('company') }} <input name="company" autocomplete="organization" value="{{ old('company') }}" maxlength="150"></label>
                <label>{{ $site->text('email') }} <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="254" aria-describedby="contact-fields"></label>
                <label>{{ $site->text('phone') }} <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="25" aria-describedby="contact-fields"></label>
                <p id="contact-fields" class="full">{{ $site->text('contact_required') }}</p>
                <label class="full">{{ $site->text('subject') }} <input name="subject" value="{{ old('subject') }}" maxlength="150"></label>
                <label class="full">{{ $site->text('message') }} <textarea name="message" maxlength="3000" minlength="10" rows="5" required>{{ old('message') }}</textarea></label>
                <div class="honeypot" aria-hidden="true"><label>{{ $site->text('website') }} <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="full check"><input name="privacy" type="checkbox" value="1" @checked(old('privacy')) required> {{ $site->text('privacy') }}</label>
                <button class="button button-primary" type="submit">{{ $site->text($quote ? 'send_quote' : 'send') }} <x-site-icon name="arrow-right" /></button>
            </form>
        @endif
        </div>
        </div>
    </div>
</div>
@endsection
