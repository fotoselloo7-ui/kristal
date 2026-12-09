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
    const show = (index) => {
        slides.forEach((slide, position) => { slide.hidden = position !== index; });
        buttons.forEach((button, position) => button.setAttribute('aria-pressed', String(position === index)));
    };
    dots.hidden = false;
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
const quoteForm = document.querySelector('[data-quote-form]');
if (quoteForm) {
    const submit = quoteForm.querySelector('button[type=submit]');
    const progress = quoteForm.querySelector('[data-quote-progress]');
    quoteForm.addEventListener('submit', () => {
        submit.disabled = true;
        progress.hidden = false;
        quoteForm.setAttribute('aria-busy', 'true');
    });
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        progress.hidden = true;
        quoteForm.removeAttribute('aria-busy');
    });
}
document.querySelector('[data-quote-result]')?.focus();
