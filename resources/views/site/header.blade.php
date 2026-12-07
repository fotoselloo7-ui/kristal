@php
    $menu = $site->records('menu');
    $submenus = [
        '/kurumsal' => $site->records('page'),
        '/hizmetler' => $site->records('service-category'),
        '/urunler' => $site->records('product-category'),
        '/uygulamalar' => $site->records('application'),
    ];
@endphp
<div class="topbar">
    <div class="container topbar-inner">
        @foreach(['phone', 'mobile'] as $field)
            @if($number = $site->setting($field))
                <a href="tel:{{ $site->telephone($number) }}"><x-site-icon name="{{ $field === 'phone' ? 'phone' : 'smartphone' }}" />{{ $number }}</a>
            @endif
        @endforeach
        @if($email = $site->setting('email'))
            <a class="topbar-end" href="mailto:{{ $email }}"><x-site-icon name="mail" />{{ $email }}</a>
        @elseif($domain = $site->setting('domain'))
            <span class="topbar-end"><x-site-icon name="globe" />{{ $domain }}</span>
        @endif
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ $site->link('/') }}" aria-label="Kristal Group anasayfa">
            <img src="{{ $site->asset('site/images/logo.webp') }}" width="612" height="152" alt="Kristal Group">
        </a>
        <button class="menu-toggle" type="button" aria-label="Ana menüyü aç" aria-expanded="false" aria-controls="main-navigation"><x-site-icon name="menu" /></button>
        <nav id="main-navigation" class="main-nav" aria-label="Ana menü">
            @foreach($menu as $item)
                @php
                    $link = $item->meta['link'] ?? '/';
                    $active = $site->path === $link || ($link !== '/' && str_starts_with($site->path, $link.'/'));
                    $children = $submenus[$link] ?? collect();
                @endphp
                @if($children->isNotEmpty())
                    <details class="nav-group">
                        <summary @class(['nav-link', 'is-active' => $active])>{{ $item->title }} <x-site-icon name="chevron-down" /></summary>
                        <div class="submenu">
                            <a href="{{ $site->link($link) }}" @if($site->path === $link) aria-current="page" @endif>{{ $item->title }}</a>
                            @foreach($children as $child)
                                <a href="{{ $site->link($site->recordPath($child)) }}" @if($site->path === $site->recordPath($child)) aria-current="page" @endif>{{ $child->label() }}</a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a @class(['nav-link', 'is-active' => $active]) href="{{ $site->link($link) }}" @if($site->path === $link) aria-current="page" @endif>{{ $item->title }}</a>
                @endif
            @endforeach
        </nav>
        <a class="button button-primary header-cta" href="{{ $site->link('/teklif') }}">TEKLİF AL <x-site-icon name="arrow-right" /></a>
    </div>
</header>
