const header = document.querySelector('.site-header');
const menuToggle = header?.querySelector('.menu-toggle');
const navigation = header?.querySelector('.main-nav');
const languages = document.querySelector('.language-chooser');

if (languages) {
    document.addEventListener('click', (event) => {
        if (!languages.contains(event.target)) languages.open = false;
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && languages.open) {
            languages.open = false;
            languages.querySelector('summary')?.focus();
        }
    });
}

if (menuToggle && navigation) {
    header.classList.add('js-enabled');
    const setMenu = (open) => {
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? (menuToggle.dataset.closeLabel || 'Ana menüyü kapat') : (menuToggle.dataset.openLabel || 'Ana menüyü aç'));
        navigation.classList.toggle('is-open', open);
        if (!open) {
            navigation.querySelectorAll('details[open]').forEach((item) => { item.open = false; });
        }
    };
    menuToggle.addEventListener('click', () => setMenu(menuToggle.getAttribute('aria-expanded') !== 'true'));
    navigation.querySelectorAll('.nav-group').forEach((group) => {
        group.addEventListener('toggle', () => {
            if (group.open) {
                navigation.querySelectorAll('details[open]').forEach((item) => {
                    if (item !== group) item.open = false;
                });
            }
        });
    });
    document.addEventListener('click', (event) => {
        if (!header.contains(event.target)) setMenu(false);
    });
    header.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const openDetails = navigation.querySelector('details[open]');
        if (openDetails) {
            openDetails.open = false;
            openDetails.querySelector('summary')?.focus();
        } else if (menuToggle.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            menuToggle.focus();
        }
    });
}

for (const slider of document.querySelectorAll('[data-slider]')) {
    const dots = slider.querySelector('.slider-dots');
    const slides = Array.from(slider.querySelectorAll('[data-slide]'));
    if (!dots) continue;
    const buttons = Array.from(dots.querySelectorAll('button'));
    const still = window.matchMedia('(prefers-reduced-motion: reduce)');
    const holds = new Set();
    let current = 0;
    let timer;
    // Autoplay waits while the visitor reads or steers the slider, and never runs with reduced motion.
    const schedule = () => {
        clearTimeout(timer);
        slider.classList.remove('is-playing');
        if (still.matches || holds.size || document.hidden) return;
        const next = (current + 1) % slides.length;
        const image = slides[next].querySelector('img[loading="lazy"]');
        if (image) image.loading = 'eager';
        void slider.offsetWidth; // restarts the progress animation of the active dot
        slider.classList.add('is-playing');
        timer = setTimeout(() => show(next), 6000);
    };
    const hold = (reason, active) => {
        if (holds.has(reason) === active) return;
        holds[active ? 'add' : 'delete'](reason);
        schedule();
    };
    const show = (index) => {
        // A taller slide may grow the slider, but it never shrinks back and moves the page below.
        if (slider.offsetHeight) slider.style.minHeight = slider.offsetHeight + 'px';
        current = index;
        // The first slide is never animated on load, so it stays the stable LCP element.
        slides.forEach((slide, position) => {
            slide.classList.toggle('is-entering', position === index && slide.hidden);
            slide.hidden = position !== index;
        });
        buttons.forEach((button, position) => button.setAttribute('aria-pressed', String(position === index)));
        schedule();
    };
    dots.hidden = false;
    slider.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') hold('hover', true); });
    slider.addEventListener('pointerleave', () => hold('hover', false));
    slider.addEventListener('focusin', (event) => { if (event.target.matches(':focus-visible')) hold('focus', true); });
    slider.addEventListener('focusout', (event) => { if (!slider.contains(event.relatedTarget)) hold('focus', false); });
    let start;
    slider.addEventListener('touchstart', (event) => {
        start = event.touches[0];
        hold('touch', true);
    }, {passive: true});
    slider.addEventListener('touchend', (event) => {
        const x = event.changedTouches[0].clientX - start.clientX;
        const y = event.changedTouches[0].clientY - start.clientY;
        holds.delete('touch');
        if (Math.abs(x) > 45 && Math.abs(x) > Math.abs(y)) show((current + (x < 0 ? 1 : -1) + slides.length) % slides.length);
        else schedule();
    }, {passive: true});
    slider.addEventListener('touchcancel', () => hold('touch', false), {passive: true});
    document.addEventListener('visibilitychange', schedule);
    still.addEventListener?.('change', schedule);
    window.addEventListener('resize', () => { slider.style.minHeight = ''; }, {passive: true});
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => hold('offscreen', !entry.isIntersecting), {threshold: 0.4}).observe(slider);
    }
    schedule();
    buttons.forEach((button, index) => {
        button.addEventListener('click', () => show(index));
        button.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const offsets = {'ArrowLeft': -1, 'ArrowRight': 1};
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? buttons.length - 1 :
                (index + offsets[event.key] + buttons.length) % buttons.length;
            show(next);
            buttons[next].focus();
        });
    });
}

for (const carousel of document.querySelectorAll('[data-products]')) {
    const track = carousel.querySelector('[data-product-track]');
    if (track.children.length < 2) continue;
    carousel.querySelectorAll('[data-product-direction]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            if (button.dataset.productDirection === '1') {
                track.append(track.firstElementChild);
            } else {
                track.prepend(track.lastElementChild);
            }
            track.scrollLeft = 0;
        });
    });
}

const consent = document.querySelector('.cookie-consent');
if (consent) {
    const storageKey = 'kristal-tracking-consent-v1';
    const settings = document.querySelector('[data-consent-settings]');
    let trackingLoaded = false;
    let preference;
    let pageviewSent = false;
    try { preference = localStorage.getItem(storageKey); } catch { preference = null; }

    const storageChoices = {
        analytics_storage: consent.dataset.analytics ? 'granted' : 'denied',
        ad_storage: consent.dataset.ads ? 'granted' : 'denied',
        ad_user_data: consent.dataset.ads ? 'granted' : 'denied',
        ad_personalization: 'denied'
    };
    const loadTracking = () => {
        if (trackingLoaded) {
            if (consent.dataset.analytics) window['ga-disable-' + consent.dataset.analytics] = false;
            window.gtag('consent', 'update', storageChoices);
            return;
        }
        const ids = [consent.dataset.analytics, consent.dataset.ads].filter(Boolean);
        if (ids.length === 0) return;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('consent', 'default', storageChoices);
        window.gtag('js', new Date());
        ids.forEach(id => window.gtag('config', id));
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(ids[0]);
        document.head.append(script);
        trackingLoaded = true;
    };
    const metric = (event) => {
        if (!consent.dataset.metrics) return Promise.resolve(false);
        const body = new URLSearchParams({event, _token: consent.dataset.csrf});
        return fetch(consent.dataset.metrics, {method:'POST', body, credentials:'same-origin', keepalive:true})
            .then(response => response.ok).catch(() => false);
    };
    const measure = async () => {
        if (!pageviewSent && await metric('grant') && preference === 'granted') {
            pageviewSent = true;
            await metric('pageviews');
        }
    };
    if (navigator.globalPrivacyControl === true && preference === 'granted') {
        preference = 'denied';
        metric('revoke');
    }
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || preference !== 'granted' || !pageviewSent) return;
        if (link.protocol === 'tel:') metric('phone');
        else if (link.hostname === 'wa.me' || link.hostname === 'api.whatsapp.com') metric('whatsapp');
        else if (link.href === consent.dataset.quote) metric('quote');
        else if (link.href === consent.dataset.contact) metric('contact');
    });

    consent.hidden = ['granted', 'denied'].includes(preference);
    if (preference === 'granted') {
        loadTracking();
        measure();
    }
    settings?.addEventListener('click', () => {
        consent.hidden = false;
        consent.querySelector('[data-consent-choice]')?.focus();
    });
    consent.addEventListener('click', (event) => {
        const button = event.target.closest('[data-consent-choice]');
        if (!button) return;
        const next = navigator.globalPrivacyControl === true ? 'denied' : button.dataset.consentChoice;
        preference = next;
        try { localStorage.setItem(storageKey, next); } catch { /* Choice applies to the current page. */ }
        if (next === 'granted') {
            loadTracking();
            if (pageviewSent) metric('grant');
            else measure();
        } else {
            metric('revoke');
        }
        if (next === 'denied' && trackingLoaded) {
            if (consent.dataset.analytics) window['ga-disable-' + consent.dataset.analytics] = true;
            window.gtag('consent', 'update', {
                analytics_storage:'denied', ad_storage:'denied', ad_user_data:'denied', ad_personalization:'denied'
            });
        }
        consent.hidden = true;
        settings?.focus();
    });
}
for (const form of document.querySelectorAll('[data-quote-form]')) {
    const submit = form.querySelector('button[type=submit]');
    const progress = form.querySelector('[data-quote-progress]');
    form.addEventListener('submit', () => {
        submit.disabled = true;
        if (progress) progress.hidden = false;
        form.setAttribute('aria-busy', 'true');
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        if (progress) progress.hidden = true;
        form.removeAttribute('aria-busy');
    });
}
document.querySelector('[data-quote-result]')?.focus();

/* Google reviews are requested only when the section approaches the viewport. */
for (const box of document.querySelectorAll('[data-reviews]')) {
    const load = () => {
        box.textContent = box.dataset.loading;
        fetch(box.dataset.reviews, {credentials: 'same-origin', headers: {Accept: 'text/html'}})
            .then(response => response.status === 200 ? response.text() : '')
            .then(html => { box.innerHTML = html; })
            .catch(() => { box.textContent = ''; });
    };
    if (!('IntersectionObserver' in window)) { load(); continue; }
    const watcher = new IntersectionObserver(entries => {
        if (!entries.some(entry => entry.isIntersecting)) return;
        watcher.disconnect();
        load();
    }, {rootMargin: '400px'});
    watcher.observe(box);
}

/* Scroll-in effect for content below the first screen. Without JavaScript everything stays visible. */
(() => {
    const limited = navigator.connection?.saveData || (navigator.hardwareConcurrency || 8) <= 2 || (navigator.deviceMemory || 8) <= 2;
    if (limited || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const targets = Array.from(document.querySelectorAll('main :is(.benefit-grid>li,.about-photo,.product-track>.content-card,.section-heading,.card-grid>.content-card,.blog-grid>.blog-card,.about-content,.quote-home>*,.location-grid>*,.product-body>.page-panel,.service-body>section)'))
        .filter(element => element.getBoundingClientRect().top > window.innerHeight);
    if (!targets.length) return;
    // Section titles rise word by word; the words stay ordinary text for screen readers.
    targets.flatMap(element => Array.from(element.querySelectorAll(element.matches('.section-heading,.about-content') ? 'h2' : ':not(*)')))
        .filter(title => !title.firstElementChild)
        .forEach(title => title.replaceChildren(...title.textContent.trim().split(/\s+/).flatMap((word, position) => {
            const span = document.createElement('span');
            span.className = 'word';
            span.style.setProperty('--word', position);
            span.textContent = word;
            return position ? [' ', span] : [span];
        })));
    const watcher = new IntersectionObserver(entries => {
        entries.filter(entry => entry.isIntersecting).forEach((entry, position) => {
            const element = entry.target;
            watcher.unobserve(element);
            element.style.setProperty('--reveal-delay', Math.min(position, 3) * 70 + 'ms');
            element.classList.add('is-in');
            setTimeout(() => element.classList.remove('reveal', 'is-in'), 1200);
        });
    }, {rootMargin: '0px 0px -6% 0px'});
    targets.forEach(element => { element.classList.add('reveal'); watcher.observe(element); });
})();

/* Shared by Laravel and every static preview page; no new routes or API calls. */
(() => {
    if (!header) return;
    const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    updateHeader();
    window.addEventListener('scroll', updateHeader, {passive: true});
    const home = header.querySelector('.brand[href]');
    if (!home) return;
    const normalizePath = value => new URL(value, document.baseURI).pathname.replace(/\/index\.html$/, '/').replace(/\/+$/, '') || '/';
    const root = new URL(home.href);
    const current = normalizePath(location.href);
    const rootPath = normalizePath(root.href);
    const locale = document.documentElement.lang || 'tr';
    const labels = ({
        tr:['Ana Sayfa','Hizmetler','Ürünler','Blog','Teklif Al','Hızlı gezinme'],
        en:['Home','Services','Products','Blog','Get a quote','Quick navigation'],
        de:['Start','Leistungen','Produkte','Blog','Angebot','Schnellnavigation'],
        ru:['Главная','Услуги','Продукция','Блог','Запрос','Быстрая навигация'],
        ar:['الرئيسية','الخدمات','المنتجات','المدونة','عرض سعر','تنقل سريع']
    })[locale];
    // Live links are emitted by Blade only when published in the current language.
    // The static Turkish preview uses the existing relative menu URLs.
    const links = Array.from(header.querySelectorAll('a[href]'));
    const menuLink = (kind, slug) => links.find(a => a.dataset.appTab === kind) ||
        (locale === 'tr' ? links.find(a => normalizePath(a.href) === (rootPath === '/' ? '' : rootPath) + '/' + slug) : null);
    const service = menuLink('services','hizmetler');
    const product = menuLink('products','urunler');
    const quote = header.querySelector('.header-cta[href]');
    const isStatic = /\/index\.html$/.test(root.pathname);
    const blogUrl = header.dataset.appBlog || (locale === 'tr' && isStatic ? new URL('blog/index.html',root).href : '');
    const options = [
        {href:home.href,label:labels?.[0] || home.textContent.trim() || 'Home',icon:'app-home',home:true},
        {href:service?.href,label:labels?.[1] || service?.textContent.trim(),icon:'snowflake'},
        {href:product?.href,label:labels?.[2] || product?.textContent.trim(),icon:'cpu'},
        {href:blogUrl,label:labels?.[3] || 'Blog',icon:'file-text'},
        {href:quote?.href,label:labels?.[4] || quote?.textContent.trim(),icon:'handshake',quote:true},
    ].filter(item => item.href && item.label);
    if (options.length < 2) return;
    const nav = document.createElement('nav');
    nav.className = 'mobile-app-nav';
    nav.setAttribute('aria-label', labels?.[5] || navigation?.getAttribute('aria-label') || 'Navigation');
    const ns = 'http://www.w3.org/2000/svg';
    for (const item of options) {
        const url = new URL(item.href,document.baseURI);
        if (url.origin !== location.origin || !['http:','https:'].includes(url.protocol)) continue;
        const a = document.createElement('a');
        a.href = url.href;
        if (item.quote) a.classList.add('app-quote');
        const target = normalizePath(url.href);
        if (current === target) a.setAttribute('aria-current','page');
        else if (!item.home && target !== '/' && current.startsWith(target + '/')) a.setAttribute('aria-current','location');
        const svg = document.createElementNS(ns,'svg');
        svg.setAttribute('class','icon'); svg.setAttribute('aria-hidden','true'); svg.setAttribute('focusable','false');
        if (item.icon === 'app-home') {
            svg.setAttribute('viewBox','0 0 24 24');
            const path = document.createElementNS(ns,'path');
            path.setAttribute('d','M3 10 12 3l9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z');
            svg.append(path);
        } else {
            const use = document.createElementNS(ns,'use');
            use.setAttribute('href','#icon-' + item.icon);
            svg.append(use);
        }
        const span = document.createElement('span'); span.textContent = item.label;
        const badge = document.createElement('span'); badge.className = 'app-tab-icon'; badge.append(svg);
        a.append(badge,span); nav.append(a);
    }
    if (nav.children.length < 2) return;
    document.body.append(nav);
    document.body.classList.add('has-app-nav');
})();

/* The interactive Google frame is only for wide screens; phones show the still street map. */
(() => {
    const frame = document.querySelector('.map-frame iframe[data-src]');
    if (!frame) return;
    const wide = window.matchMedia('(min-width:800px)');
    const load = () => { if (wide.matches && !frame.getAttribute('src')) frame.src = frame.dataset.src; };
    wide.addEventListener?.('change', load);
    load();
})();

/* The floating WhatsApp button must not cover the business name on the map. */
(() => {
    const map = document.querySelector('.map-frame');
    if (!map || !('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => document.body.classList.toggle('map-in-view', entry.intersectionRatio >= 0.35), {threshold: [0, 0.35]}).observe(map);
})();

/* Nor may it sit on top of the page's own action and send buttons. */
(() => {
    const actions = document.querySelectorAll('main :is(.product-actions, .map-actions, form button[type=submit]), .footer-credit');
    if (!actions.length || !('IntersectionObserver' in window)) return;
    const visible = new Set();
    const watcher = new IntersectionObserver(entries => {
        entries.forEach(entry => entry.isIntersecting ? visible.add(entry.target) : visible.delete(entry.target));
        document.body.classList.toggle('actions-in-view', visible.size > 0);
    });
    actions.forEach(element => watcher.observe(element));
})();
