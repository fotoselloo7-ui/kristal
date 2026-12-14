@php
    $menu = $site->records('menu')->filter(fn ($item) => $site->canLink($item->meta['link'] ?? '/'));
    $submenus = [
        '/kurumsal' => $site->records('page'),
        '/hizmetler' => $site->records('service-category'),
        '/urunler' => $site->catalogue(),
        '/uygulamalar' => $site->records('application'),
    ];
    $ownPaths = [];
    foreach ($site->ownSections() as $section) {
        $ownPaths[] = $site->recordPath($section);
        $submenus[$site->recordPath($section)] = $site->catalogue($section->slug);
    }
    // A device page lights up its own menu entry instead of "Ürünler".
    $here = $site->path;
    if (str_starts_with($here, '/urunler/') && ($product = $site->record('product', basename($here))) && ($own = $site->sectionOf($product))) {
        $here = $site->recordPath($own);
    }
@endphp
<div class="topbar">
    <div class="container topbar-inner">
        @foreach(['phone', 'mobile'] as $field)
            @if($number = $site->setting($field))
                <a href="tel:{{ $site->telephone($number) }}"><x-site-icon name="{{ $field === 'phone' ? 'phone' : 'smartphone' }}" /><bdi>{{ $number }}</bdi></a>
            @endif
        @endforeach
        @if($email = $site->setting('email'))
            <a class="topbar-end" href="mailto:{{ $email }}"><x-site-icon name="mail" />{{ $email }}</a>
        @elseif($domain = $site->setting('domain'))
            <span class="topbar-end"><x-site-icon name="globe" />{{ $domain }}</span>
        @endif
        @include('site.language-chooser')
    </div>
</div>
<header class="site-header" @if($site->canLink('/blog') && $site->records('post')->isNotEmpty()) data-app-blog="{{ $site->link('/blog') }}" @endif>
    <div class="container header-inner">
        <a class="brand" href="{{ $site->link('/') }}" aria-label="{{ $site->locale === 'tr' ? 'Kristal Group anasayfa' : 'Kristal Group · '.$site->text('home') }}">
            @include('site.brand-image', ['position' => 'header'])
        </a>
        @include('site.social-links', ['class' => 'header-social'])
        <button class="menu-toggle" type="button" aria-label="{{ $site->text('nav_open') }}" @if($site->locale !== 'tr') data-open-label="{{ $site->text('nav_open') }}" data-close-label="{{ $site->text('nav_close') }}" @endif aria-expanded="false" aria-controls="main-navigation"><x-site-icon name="menu" /></button>
        <nav id="main-navigation" class="main-nav" aria-label="{{ $site->text('nav') }}">
            @foreach($menu as $item)
                @php
                    $link = $item->meta['link'] ?? '/';
                    $active = in_array($here, $ownPaths, true)
                        ? $link === $here
                        : $here === $link || ($link !== '/' && str_starts_with($here, $link.'/'));
                    $children = $submenus[$link] ?? collect();
                @endphp
                @if($children->isNotEmpty())
                    <details class="nav-group">
                        <summary @class(['nav-link', 'is-active' => $active])>{{ $item->title }} <x-site-icon name="chevron-down" /></summary>
                        <div class="submenu">
                            <a href="{{ $site->link($link) }}" @if(in_array($link, ['/hizmetler', '/urunler'], true)) data-app-tab="{{ $link === '/hizmetler' ? 'services' : 'products' }}" @endif @if($site->path === $link) aria-current="page" @endif>{{ $item->title }}</a>
                            @foreach($children as $child)
                                <a href="{{ $site->link($site->recordPath($child)) }}" @if($site->path === $site->recordPath($child)) aria-current="page" @endif>{{ $child->label() }}</a>
                                @if($child->type === 'product')
                                    @foreach($site->subProducts($child) as $sub)
                                        <a class="submenu-sub" href="{{ $site->link($site->recordPath($sub)) }}" @if($site->path === $site->recordPath($sub)) aria-current="page" @endif>{{ $sub->label() }}</a>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </details>
                @else
                    <a @class(['nav-link', 'is-active' => $active]) href="{{ $site->link($link) }}" @if(in_array($link, ['/hizmetler', '/urunler'], true)) data-app-tab="{{ $link === '/hizmetler' ? 'services' : 'products' }}" @endif @if($site->path === $link) aria-current="page" @endif>{{ $item->title }}</a>
                @endif
            @endforeach
        </nav>
        @if($site->canLink('/teklif'))<a class="button button-primary header-cta" href="{{ $site->link('/teklif') }}">{{ $site->text('quote_cta') }} <x-site-icon name="arrow-right" /></a>@endif
    </div>
</header>
