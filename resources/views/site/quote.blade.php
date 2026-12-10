@extends('layouts.subpage')
@section('page')
@php
    $tr = fn (string $key) => $site->text('quote_'.$key);
    $errors ??= new \Illuminate\Support\ViewErrorBag;
    $feedback = $errors->getBag('quote');
    $quotePath = $site->link('/teklif');
    $policy = $site->records('legal')->first(fn ($page) => in_array($page->slug, ['kvkk', 'aydinlatma-metni', 'kvkk-aydinlatma-metni'], true));
    $serviceOptions = $site->records('service')->mapWithKeys(fn ($record) => [$record->slug => $record->label()]);
    // Detail pages link here with ?hizmet= or ?urun=; only published records are accepted.
    $requestedService = ! $site->preview && is_string(request()->query('hizmet')) ? $site->record('service', request()->query('hizmet'))?->slug : null;
    $productSlug = ! $site->preview ? old('product', request()->query('urun')) : null;
    $product = is_string($productSlug) ? $site->record('product', $productSlug) : null;
    $types = array_combine(\App\Support\ProjectQuote::TYPES, array_map(fn ($key) => $tr('type_'.$key), \App\Support\ProjectQuote::TYPES));
@endphp
<div class="page-content quote-page">
    <div class="container">
        <header class="page-heading">
            <nav class="breadcrumbs" aria-label="{{ $site->text('crumbs') }}"><a href="{{ $site->link('/') }}">{{ $site->text('home') }}</a></nav>
            <h1>{{ $title }}</h1>
            <p class="prose">{{ $description }}</p>
        </header>
        <div class="quote-layout">
            <div class="page-panel contact-panel quote-panel">
                @if(!$site->preview && $reference = session('quote_received'))
                    <section class="quote-result" role="status" tabindex="-1" data-quote-result>
                        <x-site-icon name="shield-check" />
                        <h2>{{ $tr('received') }}</h2>
                        <p>{{ $tr('reference') }} <strong>{{ $reference }}</strong></p>
                        <a class="button button-outline" href="{{ $site->link('/') }}">{{ $site->text('home') }} <x-site-icon name="arrow-right" /></a>
                    </section>
                @else
                    @if($site->preview)<p class="notice">{{ $tr('preview') }}</p>@endif
                    @if($feedback->any())<p class="errors" role="alert">{{ $tr('correct_fields') }}</p>@endif
                    <form class="quote-form" @unless($site->preview) method="post" action="{{ $quotePath }}" enctype="multipart/form-data" data-quote-form @endunless>
                        @unless($site->preview)
                            @csrf
                            <input type="hidden" name="source" value="{{ old('source', $product ? 'product' : ($requestedService ? 'service' : 'quote')) }}">
                            @if($product)
                                <input type="hidden" name="product" value="{{ $product->slug }}">
                                <p class="notice">{{ $tr('product') }}: <strong>{{ $product->label() }}</strong></p>
                            @endif
                        @endunless
                        <fieldset @disabled($site->preview)>
                            <legend><x-site-icon name="users" /> {{ $tr('identity') }}</legend>
                            <div class="inquiry-form">
                                <x-project-quote-field name="name" :label="$site->text('name')" autocomplete="name" maxlength="100" required />
                                <x-project-quote-field name="company" :label="$site->text('company')" autocomplete="organization" maxlength="150" />
                                <x-project-quote-field name="phone" :label="$site->text('phone')" type="tel" autocomplete="tel" maxlength="25" aria-describedby="quote-contact-help" />
                                <x-project-quote-field name="email" :label="$site->text('email')" type="email" autocomplete="email" maxlength="254" aria-describedby="quote-contact-help" />
                                <p id="quote-contact-help" class="full quote-help">{{ $site->text('contact_required') }}</p>
                                <x-project-quote-field name="country" :label="$tr('country')" autocomplete="country-name" maxlength="100" />
                                <x-project-quote-field name="province" :label="$tr('province')" autocomplete="address-level1" maxlength="100" />
                                <x-project-quote-field name="district" :label="$tr('district')" autocomplete="address-level2" maxlength="100" />
                            </div>
                        </fieldset>
                        <fieldset @disabled($site->preview)>
                            <legend><x-site-icon name="drafting-compass" /> {{ $tr('project') }}</legend>
                            <div class="inquiry-form">
                                <x-project-quote-field name="service" :label="$tr('service')" :options="$serviceOptions" :empty-label="$tr('unknown')" :selected="$requestedService" />
                                <x-project-quote-field name="sector" :label="$tr('sector')" maxlength="120" />
                                <x-project-quote-field name="project_type" :label="$tr('project_type')" :options="$types" :empty-label="$tr('unknown')" />
                                <x-project-quote-field name="location" :label="$tr('location')" maxlength="255" />
                                <x-project-quote-field name="area" :label="$tr('area')" type="number" min="0" max="100000000" step="any" />
                                <x-project-quote-field name="volume" :label="$tr('volume')" type="number" min="0" max="1000000000" step="any" />
                                <x-project-quote-field name="temperature" :label="$tr('temperature')" maxlength="40" />
                                <x-project-quote-field name="capacity" :label="$tr('capacity')" maxlength="80" />
                                <x-project-quote-field name="start_date" :label="$tr('start_date')" type="date" min="1900-01-01" max="2099-12-31" />
                                <x-project-quote-field name="message" :label="$tr('message')" type="textarea" maxlength="3000" minlength="10" rows="5" wide required />
                            </div>
                        </fieldset>
                        <fieldset @disabled($site->preview)>
                            <legend><x-site-icon name="file-text" /> {{ $tr('attachments') }}</legend>
                            <label class="quote-upload">
                                <span>{{ $tr('choose_files') }}</span>
                                <input type="file" name="attachments[]" accept=".pdf,.jpg,.jpeg,.png,.webp" multiple aria-describedby="quote-upload-help">
                            </label>
                            <p class="quote-help" id="quote-upload-help">{{ $tr('upload_help') }}</p>
                            @foreach(array_merge($feedback->get('attachments'), array_merge([], ...array_values($feedback->get('attachments.*')))) as $error)
                                <p class="quote-error">{{ $error }}</p>
                            @endforeach
                        </fieldset>
                        <fieldset @disabled($site->preview)>
                            @unless($site->preview)<div class="honeypot" aria-hidden="true"><label>{{ $site->text('website') }} <input name="website" tabindex="-1" autocomplete="off"></label></div>@endunless
                            <p><a class="text-link" href="{{ $policy ? $site->link($site->recordPath($policy)) : '#teklif-aydinlatma' }}">{{ $tr('privacy_notice') }}</a></p>
                            <label class="quote-check"><input name="privacy" type="checkbox" value="1" @checked(old('privacy')) required> <span>{{ $site->text('privacy') }} <span class="quote-required" aria-hidden="true">*</span></span></label>
                            @error('privacy', 'quote')<p class="quote-error">{{ $message }}</p>@enderror
                        </fieldset>
                        <div class="quote-submit">
                            <span class="quote-help" role="status" hidden data-quote-progress>{{ $tr('sending') }}</span>
                            <button class="button button-primary" type="{{ $site->preview ? 'button' : 'submit' }}" @disabled($site->preview)>{{ $site->text('send_quote') }} <x-site-icon name="arrow-right" /></button>
                        </div>
                    </form>
                @endif
            </div>
            <aside class="page-panel quote-sidebar">
                <h2>{{ $tr('process') }}</h2>
                <ol class="quote-process">
                    @foreach(['drafting-compass', 'settings', 'shield-check'] as $icon)
                        <li><x-site-icon :name="$icon" /> <span>{{ $tr('step_'.$loop->iteration) }}</span></li>
                    @endforeach
                </ol>
                <div class="form-contact quote-contact">
                    <h2>{{ $site->text('footer_contact') }}</h2>
                    @include('site.contact-links')
                </div>
                <details id="teklif-aydinlatma" open>
                    <summary>{{ $tr('privacy_notice') }}</summary>
                    <p>{{ $site->setting('company', 'Kristal Group') }} · {{ $tr('privacy_details') }}</p>
                </details>
            </aside>
        </div>
    </div>
</div>
@endsection
