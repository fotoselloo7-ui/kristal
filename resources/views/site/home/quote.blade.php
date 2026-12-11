@if($site->canLink('/teklif'))
@php
    $errors ??= new \Illuminate\Support\ViewErrorBag;
    $feedback = $errors->getBag('quote');
    $tr = fn (string $key) => $site->text('quote_'.$key);
    $services = $site->records('service')->mapWithKeys(fn ($record) => [$record->slug => $record->label()]);
    $policy = $site->records('legal')->first(fn ($page) => in_array($page->slug, ['kvkk', 'aydinlatma-metni', 'kvkk-aydinlatma-metni'], true));
    $image = $site->cover($section);
@endphp
<section class="section quote-section" id="teklif-formu">
    @if($image)<img class="quote-section-image" src="{{ $image }}" width="1600" height="533" alt="" loading="lazy" decoding="async">@endif
    <div class="container quote-home">
        <div class="quote-home-copy">
            @if($section->meta['kicker'] ?? null)<p class="kicker">{{ $section->meta['kicker'] }}</p>@endif
            <h2>{{ $section->title }}</h2>
            @if($section->excerpt)<p class="section-intro">{{ $section->excerpt }}</p>@endif
            <ol class="quote-process">
                @foreach(['drafting-compass', 'settings', 'shield-check'] as $icon)
                    <li><x-site-icon :name="$icon" /> <span>{{ $tr('step_'.$loop->iteration) }}</span></li>
                @endforeach
            </ol>
            @include('site.contact-links')
        </div>
        <div class="page-panel quote-home-panel">
            @if(! $site->preview && $reference = session('quote_received'))
                <div class="quote-result" role="status" tabindex="-1" data-quote-result>
                    <x-site-icon name="shield-check" />
                    <h3>{{ $tr('received') }}</h3>
                    <p>{{ $tr('reference') }} <strong>{{ $reference }}</strong></p>
                </div>
            @else
                @if($site->preview)<p class="notice">{{ $tr('preview') }}</p>@endif
                @if($feedback->any())<p class="errors" role="alert" tabindex="-1" data-quote-result>{{ $tr('correct_fields') }}</p>@endif
                <form class="quote-form" @unless($site->preview) method="post" action="{{ $site->link('/teklif') }}" data-quote-form @endunless>
                    @unless($site->preview)
                        @csrf
                        <input type="hidden" name="source" value="home">
                        <div class="honeypot" aria-hidden="true"><label>{{ $site->text('website') }} <input name="website" tabindex="-1" autocomplete="off"></label></div>
                    @endunless
                    <fieldset class="quote-home-fields" @disabled($site->preview)>
                        <legend class="visually-hidden">{{ $section->title }}</legend>
                        <div class="inquiry-form">
                            <x-project-quote-field name="name" :label="$site->text('name')" autocomplete="name" maxlength="100" required />
                            <x-project-quote-field name="company" :label="$site->text('company')" autocomplete="organization" maxlength="150" />
                            <x-project-quote-field name="phone" :label="$site->text('phone')" type="tel" autocomplete="tel" maxlength="25" aria-describedby="home-contact-help" />
                            <x-project-quote-field name="email" :label="$site->text('email')" type="email" autocomplete="email" maxlength="254" aria-describedby="home-contact-help" />
                            <p id="home-contact-help" class="full quote-help">{{ $site->text('contact_required') }}</p>
                            <x-project-quote-field name="service" :label="$tr('service')" :options="$services" :empty-label="$tr('unknown')" />
                            <x-project-quote-field name="location" :label="$tr('location')" maxlength="255" />
                            <x-project-quote-field name="message" :label="$tr('message')" type="textarea" maxlength="3000" minlength="10" rows="4" wide required />
                        </div>
                        <details class="quote-notice">
                            <summary>{{ $tr('privacy_notice') }}</summary>
                            <p>{{ $site->setting('company', 'Kristal Group') }} · {{ $tr('privacy_details') }}</p>
                            @if($policy)<p><a class="text-link" href="{{ $site->link($site->recordPath($policy)) }}">{{ $policy->title }}</a></p>@endif
                        </details>
                        <label class="quote-check"><input name="privacy" type="checkbox" value="1" @checked(old('privacy')) required> <span>{{ $site->text('privacy') }} <span class="quote-required" aria-hidden="true">*</span></span></label>
                        @error('privacy', 'quote')<p class="quote-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <p class="quote-detailed">{{ $site->text('home_quote_detailed') }}: <a class="text-link" href="{{ $site->link('/teklif') }}">{{ $site->text('home_quote_detailed_link') }}</a></p>
                    <div class="quote-submit">
                        <span class="quote-help" role="status" hidden data-quote-progress>{{ $tr('sending') }}</span>
                        <button class="button button-primary" type="{{ $site->preview ? 'button' : 'submit' }}" @disabled($site->preview)>{{ $site->text('home_quote_submit') }} <x-site-icon name="arrow-right" /></button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
@endif
