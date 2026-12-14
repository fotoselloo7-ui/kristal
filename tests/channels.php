<?php

declare(strict_types=1);

use App\Mail\InquiryNotification;
use App\Models\Content;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use App\Support\CustomerReviews;
use App\Support\GoogleReviews;
use App\Support\InquiryNotifier;
use App\Support\MapSettings;
use App\Support\SeoAudit;
use App\Support\Site;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

foreach ([
    'APP_ENV' => 'testing', 'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)), 'APP_URL' => 'https://kristalgroups.com',
    'APP_CONFIG_CACHE' => sys_get_temp_dir().'/kristal-test-'.bin2hex(random_bytes(12)).'.php',
    'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array',
    'MAIL_MAILER' => 'array', 'GOOGLE_PLACES_API_KEY' => '',
] as $name => $value) {
    $_SERVER[$name] = $_ENV[$name] = $value;
}

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(ConsoleKernel::class)->bootstrap();
set_exception_handler(function (Throwable $failure): void {
    fwrite(STDERR, $failure->getMessage().PHP_EOL.$failure->getFile().':'.$failure->getLine().PHP_EOL);
    exit(1);
});

function check(bool $test, string $label): void
{
    if (! $test) {
        throw new RuntimeException($label);
    }
    echo 'OK '.$label.PHP_EOL;
}

check(DB::connection()->getDatabaseName() === ':memory:', 'Isolated in-memory test database');
check(Artisan::call('migrate', ['--seed' => true]) === 0, 'Migrations and sample content seed');

$http = $app->make(HttpKernel::class);
$call = function (string $path, string $method = 'GET', array $data = []) use ($app, $http) {
    $app['cache']->flush();
    $session = $app['session']->driver();
    $session->start();
    if ($method === 'POST') {
        $data += ['_token' => $session->token()];
    }
    $request = Request::create($path, $method, $data);
    $response = $http->handle($request);
    $http->terminate($request, $response);

    return $response;
};
$sent = fn () => app('mail.manager')->mailer()->getSymfonyTransport()->messages();

// Contact details and homepage channels.
$home = $call('/')->getContent();
check(str_contains($home, 'tel:+905412251007') && str_contains($home, 'mailto:info@kristalgroups.com')
    && str_contains($home, 'https://wa.me/905412251007?text=Merhaba%2C%20Kristal%20Group'), 'Confirmed phone, email and WhatsApp links');
foreach (['/', '/iletisim', '/teklif', '/hizmetler/endustriyel-sogutma', '/urunler/evaporatorler'] as $path) {
    $page = $call($path)->getContent();
    check(! str_contains($page, '528 50 01') && ! str_contains($page, '152 10 07') && str_contains($page, 'class="whatsapp-float"'), 'No retired number and WhatsApp button on '.$path);
}
check(str_contains($call('/urunler/evaporatorler')->getContent(), rawurlencode('Evaporatörler (Hava Soğutucular) hakkında bilgi ve teklif')), 'Product WhatsApp message names the product');
$positions = array_map(fn (string $id) => strpos($home, 'id="'.$id.'"'), ['bilgi-merkezi', 'yorumlar', 'teklif-formu', 'konum']);
check(! in_array(false, $positions, true) && $positions === array_values(Illuminate\Support\Arr::sort($positions)), 'Blog, reviews, quote form and location appear in order');
check(str_contains($home, 'name="source" value="home"') && str_contains($home, 'value="endustriyel-sogutma"') && ! str_contains($home, 'data-reviews='), 'Homepage form lists published services and hides unavailable reviews');
check(substr_count($home, 'data-src="https://www.google.com/maps/embed?pb=') === 1 && substr_count($home, 'google.com/maps/embed?pb=') === 2 && str_contains($home, 'loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"'), 'Homepage map uses the verified embed');
check(substr_count($call('/iletisim')->getContent(), 'data-src="https://www.google.com/maps/embed?pb=') === 1, 'Contact page map');
$identity = SiteSetting::where('key', 'identity')->firstOrFail();
$identity->update(['value' => array_replace($identity->value, ['phone' => '0555 000 11 22', 'whatsapp_enabled' => false])]);
$changed = $call('/')->getContent();
check(str_contains($changed, 'tel:+905550001122') && ! str_contains($changed, 'tel:+905412251007') && ! str_contains($changed, 'class="whatsapp-float"'), 'Site Settings drive every contact link and the WhatsApp switch');
$identity->update(['value' => array_replace($identity->value, ['phone' => '0541 225 10 07', 'whatsapp_enabled' => true])]);

// Inquiry storage, validation, source tracking and notification.
$valid = ['name' => 'Deneme Kişi', 'email' => 'ziyaretci@example.com', 'message' => 'Elma deposu için teklif istiyorum.', 'privacy' => '1'];
$response = $call('/teklif', 'POST', $valid + ['source' => 'home', 'service' => 'endustriyel-sogutma']);
$inquiry = Inquiry::latest('id')->firstOrFail();
check($response->getStatusCode() === 302 && str_ends_with($response->headers->get('Location'), '#teklif-formu')
    && $inquiry->source === 'home' && preg_match('/^KG-[A-Z0-9]{8}$/', $inquiry->reference) === 1, 'Homepage quote is stored with source and reference');
check($inquiry->notification_status === 'sent' && count($sent()) === 1, 'Quote notification is sent once');
$message = $sent()[0]->getOriginalMessage();
check($message->getTo()[0]->getAddress() === 'info@kristalgroups.com' && $message->getReplyTo()[0]->getAddress() === 'ziyaretci@example.com'
    && $message->getFrom()[0]->getAddress() !== 'ziyaretci@example.com' && str_contains($message->getSubject(), 'Yeni Teklif Talebi – '.$inquiry->reference),
    'Recipient, Reply-To, From and subject follow the mail rules');
check(str_contains($message->getHtmlBody(), $inquiry->reference) && str_contains($message->getHtmlBody(), 'https://kristalgroups.com/admin/teklif-talepleri')
    && str_contains((string) $message->getTextBody(), 'Elma deposu'), 'HTML and text bodies carry the panel link and request');
$count = Inquiry::count();
$call('/teklif', 'POST', ['name' => 'X', 'message' => 'Kısa değil bir mesaj', 'privacy' => '1', 'source' => 'home']);
$call('/teklif', 'POST', $valid + ['product' => 'olmayan-urun']);
$call('/teklif', 'POST', $valid + ['service' => 'olmayan-hizmet']);
$call('/teklif', 'POST', $valid + ['website' => 'https://spam.example']);
check(Inquiry::count() === $count, 'Missing contact, unknown reference and honeypot submissions are rejected');
$call('/teklif', 'POST', $valid + ['product' => 'evaporatorler']);
$inquiry = Inquiry::latest('id')->firstOrFail();
check($inquiry->source === 'product' && $inquiry->project['product_title'] === 'Evaporatörler (Hava Soğutucular)', 'Product reference is verified and recorded');
$call('/iletisim', 'POST', $valid);
$inquiry = Inquiry::latest('id')->firstOrFail();
check($inquiry->kind === 'message' && $inquiry->source === 'contact' && filled($inquiry->reference) && $inquiry->notification_status === 'sent', 'Contact message gets its own reference and notification');

// SMTP failure keeps the record and allows a retry without duplicates.
SiteSetting::updateOrCreate(['key' => 'smtp'], ['value' => [
    'enabled' => true, 'scheme' => 'smtp', 'host' => '127.0.0.1', 'port' => 9, 'from' => 'info@kristalgroups.com', 'recipient' => 'info@kristalgroups.com',
]]);
$count = Inquiry::count();
$response = $call('/teklif', 'POST', $valid);
$failed = Inquiry::latest('id')->firstOrFail();
check($response->getStatusCode() === 302 && Inquiry::count() === $count + 1 && $failed->notification_status === 'failed' && filled($failed->notification_error), 'Unreachable SMTP keeps the quote and records the failure');
SiteSetting::where('key', 'smtp')->delete();
check(InquiryNotifier::send($failed->fresh(), false) === 'sent' && Inquiry::count() === $count + 1 && $failed->fresh()->notification_attempts === 2, 'Retry reuses the same record');
config(['mail.default' => 'log']);
check(InquiryNotifier::send($failed->fresh(), false) === 'not_configured', 'The log mailer is never reported as sent');
config(['mail.default' => 'array']);

// The confirmation to the visitor goes out only when it is switched on in the panel.
SiteSetting::updateOrCreate(['key' => 'smtp'], ['value' => ['send_receipt' => true]]);
Mail::mailer()->getSymfonyTransport()->flush();
$call('/teklif', 'POST', ['email' => 'visitor@example.test'] + $valid);
$sent = Mail::mailer()->getSymfonyTransport()->messages();
$last = $sent->last()?->getOriginalMessage();
check($sent->count() === 2 && $last->getTo()[0]->getAddress() === 'visitor@example.test'
    && str_contains($last->getHtmlBody(), 'Saygılarımızla') && str_contains($last->getHtmlBody(), 'wa.me'), 'The visitor receives a signed confirmation when it is enabled');
SiteSetting::where('key', 'smtp')->delete();

// Support requests: own page, company notification, visitor confirmation.
$page = $call('/destek')->getContent();
check(substr_count($page, '<h1') === 1 && str_contains($page, 'Destek Talebi Oluşturun') && str_contains($page, 'name="email"'), 'Support page offers its own form');
$support = ['name' => 'Destek Kişi', 'email' => 'destek@example.test', 'subject' => 'Soğuk oda arızası', 'message' => 'Evaporatör buz tutuyor, bakım istiyorum.', 'privacy' => '1'];
$count = Inquiry::count();
$call('/destek', 'POST', ['email' => '', 'phone' => '0541 225 10 07'] + $support);
$call('/destek', 'POST', ['subject' => ''] + $support);
check(Inquiry::count() === $count, 'A support request needs an e-mail address and a subject');
SiteSetting::updateOrCreate(['key' => 'smtp'], ['value' => ['send_receipt' => true]]);
Mail::mailer()->getSymfonyTransport()->flush();
$response = $call('/destek', 'POST', $support);
$ticket = Inquiry::latest('id')->firstOrFail();
[$notice, $receipt] = Mail::mailer()->getSymfonyTransport()->messages()->map->getOriginalMessage()->values()->all();
check($response->getStatusCode() === 302 && str_ends_with($response->headers->get('Location'), '/destek') && $ticket->kind === 'support' && $ticket->source === 'support' && $ticket->status === 'new', 'Support request is stored as its own kind');
check(str_contains($notice->getSubject(), 'Yeni Destek Talebi – '.$ticket->reference) && str_contains($notice->getHtmlBody(), '/admin/destek-talepleri')
    && $receipt->getTo()[0]->getAddress() === 'destek@example.test' && str_contains($receipt->getHtmlBody(), 'destek talebiniz'), 'Company and visitor are both told about the support request');

// Answering from the panel mails the visitor and keeps the answer.
Mail::mailer()->getSymfonyTransport()->flush();
$answer = "Yarın saat 10:00'da ekibimiz gelecek.\n<b>Not</b>";
check(InquiryNotifier::reply($ticket, $answer, 1) === 'sent', 'Answer is handed to the mail server');
$reply = Mail::mailer()->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
$ticket->refresh();
check($reply->getTo()[0]->getAddress() === 'destek@example.test' && $reply->getReplyTo()[0]->getAddress() === 'info@kristalgroups.com'
    && str_contains($reply->getSubject(), 'Talebinize yanıt – '.$ticket->reference) && str_contains($reply->getHtmlBody(), '&lt;b&gt;Not')
    && str_contains($reply->getHtmlBody(), 'wa.me') && str_contains((string) $reply->getTextBody(), 'ekibimiz gelecek'), 'The visitor receives the signed, escaped answer');
check($ticket->status === 'answered' && $ticket->replies[0]['body'] === $answer && $ticket->replies[0]['user_id'] === 1, 'The answer and its status are recorded');
$quote = Inquiry::where('kind', 'quote')->where('status', 'new')->whereNotNull('email')->latest('id')->firstOrFail();
InquiryNotifier::reply($quote, 'Teklifiniz hazırlanıyor.', 1);
$quote->refresh();
check($quote->status === 'contacted' && collect($quote->status_history)->last()['status'] === 'contacted', 'Answering a quote moves it to contacted');
SiteSetting::updateOrCreate(['key' => 'smtp'], ['value' => ['enabled' => true, 'scheme' => 'smtp', 'host' => '127.0.0.1', 'port' => 9, 'from' => 'info@kristalgroups.com']]);
$unsent = InquiryNotifier::reply($ticket, 'Ulaşmayacak yanıt', 1);
SiteSetting::where('key', 'smtp')->delete();
config(['mail.default' => 'log']);
$logged = InquiryNotifier::reply($ticket, 'Günlüğe düşecek yanıt', 1);
config(['mail.default' => 'array']);
$ticket->email = null;
check($unsent === 'failed' && $logged === 'not_configured' && InquiryNotifier::reply($ticket, 'Adres yok', 1) === 'no_email'
    && count($ticket->fresh()->replies) === 1, 'An answer that was not sent is never recorded as sent');
$agent = new App\Models\User(['name' => 'Fixture Agent', 'email' => 'agent@example.test', 'password' => bin2hex(random_bytes(12))]);
$agent->is_admin = true;
$agent->save();
$app['cache']->flush();
Filament\Facades\Filament::setCurrentPanel('admin');
$desk = fn () => Livewire\Livewire::actingAs($agent)->test(App\Filament\Resources\InquiryResource\Pages\ManageSupport::class);
$answerFromPanel = fn (string $body) => $desk()->call('mountAction', 'reply', [], ['table' => true, 'recordKey' => (string) $ticket->id])
    ->set('mountedActions.0.data.body', $body)->call('callMountedAction');
$empty = $answerFromPanel('')->errors()->has('mountedActions.0.data.body');
$done = $answerFromPanel('Panelden yazılan yanıt')->errors()->isEmpty();
check($empty && $done && collect($ticket->fresh()->replies)->last()['body'] === 'Panelden yazılan yanıt', 'The panel requires text and sends the answer');
auth()->login(App\Models\User::create(['name' => 'Fixture Writer', 'email' => 'writer@example.test', 'password' => bin2hex(random_bytes(12))]));
check(! App\Filament\Resources\SupportInquiryResource::canViewAny() && ! auth()->user()->can('update', $ticket), 'Only an administrator reads and answers requests');
auth()->logout();

// Map validation.
$still = view('site.map', ['site' => new Site(path: '/')])->render();
check(str_contains($still, 'data-src="https://www.google.com/maps/embed') && str_contains($still, 'https://tile.openstreetmap.org/16/') && str_contains($still, '© OpenStreetMap'),
    'Phones get a still street map with credit; the Google frame waits for wide screens');
$instagram = 'href="https://www.instagram.com/kristalgroups"';
check(substr_count($home, $instagram) === 2 && str_contains($home, 'social-links header-social') && str_contains($home, 'social-links footer-social') && ! str_contains($home, 'aria-label="Facebook"'),
    'Entered social accounts appear in the header and footer, the empty ones do not');
SiteSetting::updateOrCreate(['key' => App\Support\SocialLinks::KEY], ['value' => ['instagram' => null, 'facebook' => 'https://evil.example/kristal', 'youtube' => 'javascript:alert(1)']]);
check(App\Support\SocialLinks::current() === [] && ! str_contains($call('/iletisim')->getContent(), 'social-links'), 'Cleared or foreign social addresses show no icon');
SiteSetting::where('key', App\Support\SocialLinks::KEY)->delete();
$bottom = substr($home, strpos($home, 'class="footer-bottom"'));
check(str_contains($bottom, 'class="footer-credit" href="https://netvera.tr"') && ! str_contains($bottom, '/site-haritasi'), 'The bottom line carries the signature link instead of the site map');
SiteSetting::updateOrCreate(['key' => App\Support\FooterCredit::KEY], ['value' => ['credit_text' => 'Deneme imza', 'credit_url' => 'javascript:alert(1)']]);
$changed = $call('/iletisim')->getContent();
check(str_contains($changed, '<span class="footer-credit">Deneme imza</span>') && ! str_contains($changed, 'javascript:alert'), 'The panel text is shown and an unsafe link is dropped');
SiteSetting::where('key', App\Support\FooterCredit::KEY)->delete();
SiteSetting::updateOrCreate(['key' => MapSettings::KEY], ['value' => ['embed_url' => 'https://evil.example/embed', 'business_url' => 'javascript:alert(1)']]);
$map = MapSettings::current();
check($map['embed_url'] === null && str_starts_with($map['business_url'], 'https://www.google.com/maps?cid=')
    && preg_match(MapSettings::EMBED_PATTERN, MapSettings::defaults()['embed_url']) === 1
    && preg_match(MapSettings::EMBED_PATTERN, 'https://www.google.com/maps/embed?pb="><script>') === 0, 'Only Google Maps embed addresses are accepted');
SiteSetting::where('key', MapSettings::KEY)->delete();

// Google reviews: no data without credentials, filtering disclosure, and no stored content.
check(! GoogleReviews::ready() && $call('/google-yorumlari')->getStatusCode() === 204, 'Reviews stay empty without credentials');
config(['kristal.google_places_key' => 'test-key']);
SiteSetting::create(['key' => MapSettings::KEY, 'value' => ['place_id' => 'ChIJtest_place_identifier_123']]);
SiteSetting::create(['key' => GoogleReviews::KEY, 'value' => ['source' => 'google', 'enabled' => true, 'ratings' => [4, 5], 'count' => 3, 'daily_limit' => 2]]);
Http::fake(['places.googleapis.com/*' => Http::response(['displayName' => ['text' => 'Kristal'], 'rating' => 4.2, 'userRatingCount' => 37, 'reviews' => [
    ['rating' => 5, 'text' => ['text' => 'Fixture five star'], 'originalText' => ['text' => 'Original fixture'], 'authorAttribution' => ['displayName' => 'Fixture Author', 'uri' => 'https://www.google.com/maps/contrib/1'], 'googleMapsUri' => 'https://www.google.com/maps/reviews/1'],
    ['rating' => 2, 'text' => ['text' => 'Fixture two star'], 'authorAttribution' => ['displayName' => 'Other']],
]])]);
$fragment = $call('/google-yorumlari');
$html = $fragment->getContent();
check($fragment->getStatusCode() === 200 && str_contains($html, 'Fixture five star') && ! str_contains($html, 'Fixture two star')
    && str_contains($html, '4,2') && str_contains($html, '37') && str_contains($html, '4, 5 yıldızlı seçilmiş') && str_contains($html, 'Google Maps')
    && str_contains($html, 'Google tarafından çevrildi') && str_contains($fragment->headers->get('Cache-Control'), 'no-store'), 'Review fragment shows attribution, filter notice and the Google total');
check(Http::recorded(fn ($request) => $request->hasHeader('X-Goog-Api-Key', 'test-key') && str_contains($request->url(), 'ChIJtest_place_identifier_123'))->count() === 1, 'Server-side request carries the key and the configured Place ID');
check(! str_contains((string) json_encode(SiteSetting::pluck('value')->all()), 'Fixture five star'), 'Review content is never written to the database');
$call('/google-yorumlari');
check($call('/google-yorumlari')->getStatusCode() === 204 && GoogleReviews::status()['calls'] === 2, 'Daily request limit stops further API calls');
$home = $call('/')->getContent();
check(str_contains($home, 'data-reviews=') && ! str_contains($home, 'test-key') && ! str_contains($home, 'AggregateRating'), 'Homepage never exposes the key or review schema');

// Comments typed in the panel: only switched-on and confirmed entries, never presented as Google content.
SiteSetting::updateOrCreate(['key' => GoogleReviews::KEY], ['value' => ['source' => 'manual', 'enabled' => true]]);
check(! str_contains($call('/')->getContent(), 'class="review-card"'), 'No comment cards are shown before one is added');
SiteSetting::updateOrCreate(['key' => CustomerReviews::KEY], ['value' => ['items' => [
    ['author' => 'Fixture Customer', 'text' => 'Fixture own comment', 'rating' => 4, 'published' => true, 'confirmed' => true],
    ['author' => 'Draft', 'text' => 'Fixture draft comment', 'published' => false, 'confirmed' => true],
    ['author' => 'Unconfirmed', 'text' => 'Fixture unconfirmed comment', 'published' => true, 'confirmed' => false],
]]]);
$own = $call('/')->getContent();
check(str_contains($own, 'Fixture own comment') && ! str_contains($own, 'Fixture draft comment') && ! str_contains($own, 'Fixture unconfirmed comment')
    && ! str_contains($own, 'data-reviews=') && ! str_contains($own, 'google-attribution') && ! str_contains($own, 'AggregateRating')
    && $call('/google-yorumlari')->getStatusCode() === 204, 'Homepage shows only confirmed own comments, without Google attribution or API calls');
check(! str_contains(App\Http\Controllers\SiteController::homeView(new App\Support\Site(preview: true))->render(), 'Fixture own comment'), 'Own comments never reach the static preview');

$reviewer = new App\Models\User(['name' => 'Fixture Admin', 'email' => 'reviews@example.test', 'password' => bin2hex(random_bytes(12))]);
$reviewer->is_admin = true;
$reviewer->save();
Filament\Facades\Filament::setCurrentPanel(Filament\Facades\Filament::getPanel('admin'));
$entry = ['author' => 'Panel Customer', 'role' => null, 'rating' => 5, 'text' => 'Saved from the panel', 'published' => true, 'confirmed' => false];
$panel = fn (array $item) => Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\ReviewSettings::class)
    ->set('data.items', ['one' => $item])->call('save');
$rejected = $panel($entry)->errors()->has('data.items.one.confirmed') && CustomerReviews::published(6)[0]['author'] === 'Fixture Customer';
$accepted = $panel(['confirmed' => true] + $entry)->errors()->isEmpty() && CustomerReviews::published(6)[0]['author'] === 'Panel Customer';
check($rejected && $accepted && GoogleReviews::settings()['source'] === 'manual', 'Panel saves a published comment only with the permission confirmation');
Illuminate\Support\Facades\Storage::fake('public');
$disk = Illuminate\Support\Facades\Storage::disk('public');
$uploaded = Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\ReviewSettings::class)
    ->set('data.items', ['one' => ['confirmed' => true, 'photo' => []] + $entry])
    ->set('data.items.one.photo', [Illuminate\Http\UploadedFile::fake()->image('profile.jpg', 600, 400)])->call('save');
$photo = CustomerReviews::published(6)[0]['photo'];
check($uploaded->errors()->isEmpty() && $photo && $disk->exists($photo) && array_slice(getimagesizefromstring($disk->get($photo)), 0, 2) === [160, 160]
    && str_contains($call('/')->getContent(), $photo), 'A customer photo is saved as a small square and shown with the comment');
$again = Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\ReviewSettings::class)->call('save');
check($again->errors()->isEmpty() && CustomerReviews::published(6)[0]['photo'] === $photo && $disk->exists($photo), 'Saving again keeps the stored customer photo');
Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\ReviewSettings::class)->set('data.items', ['one' => ['confirmed' => true] + $entry])->call('save');
check(! $disk->exists($photo) && str_contains($call('/')->getContent(), 'class="review-initial"'), 'A removed photo is deleted and the initial is shown instead');
auth()->logout();

// E-mail signature and banner: company defaults, escaping, switch-off, and who may change it.
$sample = Inquiry::latest('id')->firstOrFail();
$render = fn () => (new InquiryNotification($sample, 'https://kristalgroups.com/admin'))->render();
$mail = $render();
check(str_contains($mail, 'tel:+905412251007') && str_contains($mail, 'https://wa.me/905412251007') && str_contains($mail, 'Tazelik Kalır')
    && str_contains($mail, 'https://kristalgroups.com/teklif'), 'Outgoing mail carries the company signature and banner');
SiteSetting::updateOrCreate(['key' => App\Support\MailSignature::KEY], ['value' => ['name' => '<script>x</script>', 'banner_url' => 'javascript:alert(1)', 'banner_image' => '../.env']]);
$mail = $render();
check(! str_contains($mail, '<script>x') && ! str_contains($mail, 'javascript:') && App\Support\MailSignature::data()['banner_image'] === null, 'Signature text is escaped and unsafe links and paths are ignored');
SiteSetting::updateOrCreate(['key' => App\Support\MailSignature::KEY], ['value' => ['enabled' => false]]);
check(! str_contains($render(), 'wa.me') && str_contains((new App\Mail\SmtpTest)->render(), 'SMTP bağlantısı'), 'A switched-off signature disappears and the test mail still renders');
SiteSetting::where('key', App\Support\MailSignature::KEY)->delete();
$disk->put(App\Support\MailSignature::DIRECTORY.'/banner.png', 'x');
SiteSetting::create(['key' => App\Support\MailSignature::KEY, 'value' => ['banner_image' => App\Support\MailSignature::DIRECTORY.'/banner.png'] + App\Support\MailSignature::defaults()]);
$resaved = Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\EmailSignature::class)->call('save');
check($resaved->errors()->isEmpty() && $disk->exists(App\Support\MailSignature::DIRECTORY.'/banner.png'), 'Saving the signature again keeps the uploaded banner: '.json_encode($resaved->errors()->all()));
SiteSetting::where('key', App\Support\MailSignature::KEY)->delete();
$signature = fn () => Livewire\Livewire::actingAs($reviewer)->test(App\Filament\Pages\EmailSignature::class);
$bad = $signature()->set('data.banner_url', 'http://example.test')->call('save')->errors()->has('data.banner_url');
$good = $signature()->set('data.name', 'Panel Person')->call('save')->errors()->isEmpty() && App\Support\MailSignature::data()['name'] === 'Panel Person';
$editor = new App\Models\User(['name' => 'Fixture Editor', 'email' => 'editor@example.test', 'password' => bin2hex(random_bytes(12))]);
$editor->save();
auth()->login($editor);
$blocked = ! App\Filament\Pages\EmailSignature::canAccess();
auth()->logout();
check($bad && $good && $blocked, 'Only an administrator edits the signature and only https links are saved');
SiteSetting::where('key', App\Support\MailSignature::KEY)->delete();

// The server setup creates the account with hidden, twice-typed input and the same 12-character rule.
$answers = new ArrayObject;
$app->bind(Illuminate\Console\OutputStyle::class, fn ($app, array $given) => new class($given['input'], $given['output'], $answers) extends Illuminate\Console\OutputStyle {
    public function __construct($input, $output, private ArrayObject $answers) { parent::__construct($input, $output); }

    public function askQuestion(Symfony\Component\Console\Question\Question $question): mixed
    {
        $next = $this->answers->offsetGet(0);
        $this->answers->exchangeArray(array_slice($this->answers->getArrayCopy(), 1));

        return $next;
    }
});
$make = function (string $first, string $second) use ($answers): int {
    $answers->exchangeArray([$first, $second]);

    return Artisan::call('kristal:admin', ['--name' => 'Server Admin', '--email' => 'server@example.test']);
};
$secret = bin2hex(random_bytes(9));
check($make('Short2025-', 'Short2025-') === 1 && $make($secret, $secret.'x') === 1 && $make($secret, $secret) === 0
    && App\Models\User::where('email', 'server@example.test')->value('is_admin'), 'Setup command refuses short or mismatched passwords');
$app->offsetUnset(Illuminate\Console\OutputStyle::class);

// Long-form pages, preselection and the content import.
$service = $call('/hizmetler/soklama')->getContent();
check(substr_count($service, '<h1') === 1 && str_contains($service, '"@type":"FAQPage"') && str_contains($service, '"@type":"Service"')
    && str_contains($service, 'class="detail-table"') && str_contains($service, '?hizmet=soklama') && ! str_contains($service, 'AggregateRating'),
    'Service page has one H1, FAQ data, selection table and preselected quote link');
$product = $call('/urunler/evaporatorler')->getContent();
check(str_contains($product, '?urun=evaporatorler') && str_contains($product, 'button-whatsapp') && ! str_contains($product, '"offers"')
    && ! str_contains($product, 'Temsili'), 'Product page offers quote and WhatsApp without an invented offer');
check(str_contains($call('/teklif?hizmet=soklama')->getContent(), 'value="soklama" selected')
    && str_contains($call('/teklif?urun=evaporatorler')->getContent(), 'name="product" value="evaporatorler"')
    && ! str_contains($call('/teklif?urun=olmayan')->getContent(), 'name="product"'), 'Only published records are preselected');

$edited = Content::where(['type' => 'service', 'slug' => 'soklama'])->firstOrFail();
$edited->update(['body' => 'Panelde yazılan metin']);
$starter = collect(Database\Seeders\KristalContent::starterRecords())->firstWhere('slug', 'iklimlendirme');
$untouched = Content::where(['type' => 'service', 'slug' => 'iklimlendirme'])->firstOrFail();
$untouched->update(['body' => $starter['body'], 'excerpt' => null, 'meta' => ['subtitle' => '(HVAC) Sistemleri', 'seo_title' => 'Panel başlığı']]);
$result = Database\Seeders\KristalPages::import();
check($edited->fresh()->body === 'Panelde yazılan metin' && in_array('/hizmetler/soklama', $result['kept'], true), 'Import keeps pages edited in the panel');
$untouched->refresh();
check(filled($untouched->meta['blocks'] ?? null) && $untouched->meta['seo_title'] === 'Panel başlığı' && filled($untouched->meta['related'] ?? null),
    'Import fills untouched pages without replacing filled search fields');

// Structured data, headers and audit.
check(str_contains($home, '"@type":"Organization"') && str_contains($home, '"@type":"WebSite"') && str_contains($home, '"telephone":"+905412251007"')
    && ! str_contains($home, 'LocalBusiness'), 'Organization and WebSite data without an unverified address');
$response = $call('/');
check(str_contains($response->headers->get('Content-Security-Policy'), "frame-src https://www.google.com")
    && $response->headers->get('X-Content-Type-Options') === 'nosniff' && $response->headers->get('X-Frame-Options') === 'SAMEORIGIN', 'Security headers on public pages');
check(! str_contains((string) $call('/admin/login')->headers->get('Content-Security-Policy'), 'script-src'), 'Panel keeps its scripts');
$audit = SeoAudit::run();
check($audit['pages'] > 20 && $audit['score'] >= 0 && $audit['score'] <= 100, 'SEO audit runs over published pages');
echo 'AUDIT errors='.$audit['issues']->where('level', 'error')->count().' warnings='.$audit['issues']->where('level', 'warning')->count().PHP_EOL;

// Share images shipped with the application survive a save in the panel.
$stored = ['og_image' => 'site/images/blog/endustriyel-soguk-oda-nedir-og.webp', 'blocks' => [['heading' => 'A']]];
check(App\Filament\Resources\Support\SeoFields::mergeMeta($stored, ['og_image' => null])['og_image'] === $stored['og_image']
    && App\Filament\Resources\Support\SeoFields::mergeMeta($stored, ['og_image' => 'cms/images/yeni.webp'])['og_image'] === 'cms/images/yeni.webp'
    && App\Filament\Resources\Support\SeoFields::mergeMeta(['og_image' => 'cms/images/eski.webp'], ['og_image' => null])['og_image'] === null,
    'Panel save keeps bundled share images and still lets uploads be replaced or removed');
