<?php

namespace App\Support;

use App\Models\SiteSetting;

/** The signature and banner placed under outgoing site e-mails and offered for webmail. */
final class MailSignature
{
    public const KEY = 'mail_signature';

    public const DIRECTORY = 'mail';

    public static function defaults(): array
    {
        $identity = SiteSetting::where('key', 'identity')->value('value') ?? [];

        return [
            'enabled' => true,
            'name' => null,
            'title' => null,
            'company' => $identity['title'] ?? 'Kristal Group',
            'company_line' => $identity['company'] ?? null,
            'phone' => $identity['phone'] ?? null,
            'whatsapp' => $identity['whatsapp'] ?? null,
            'email' => $identity['email'] ?? null,
            'website' => $identity['domain'] ?? null,
            'address' => $identity['address'] ?? null,
            'show_banner' => true,
            'banner_heading' => 'Zaman Durur, Tazelik Kalır',
            'banner_text' => 'Endüstriyel Soğutma · Soğuk Oda · İklimlendirme',
            'banner_button' => 'Teklif Al',
            'banner_url' => null,
            'banner_image' => null,
        ];
    }

    /** A field cleared in the panel stays empty; only never-saved fields take the company defaults. */
    public static function current(): array
    {
        $saved = SiteSetting::where('key', self::KEY)->value('value');

        return array_replace(self::defaults(), is_array($saved) ? $saved : []);
    }

    /** Everything the HTML and plain-text templates print. */
    public static function data(): array
    {
        $values = self::current();
        $site = new Site;
        $contacts = [];
        if (filled($values['phone'])) {
            $contacts[] = ['label' => 'Telefon', 'text' => $values['phone'], 'href' => 'tel:'.$site->telephone($values['phone'])];
        }
        if (filled($values['whatsapp'])) {
            $contacts[] = ['label' => 'WhatsApp', 'text' => $values['whatsapp'], 'href' => 'https://wa.me/'.ltrim($site->telephone($values['whatsapp']), '+')];
        }
        if (filled($values['email'])) {
            $contacts[] = ['label' => 'E-posta', 'text' => $values['email'], 'href' => 'mailto:'.$values['email']];
        }
        if (filled($values['website'])) {
            $contacts[] = ['label' => 'Web', 'text' => $values['website'], 'href' => 'https://'.$values['website']];
        }

        // "Zaman Durur, Tazelik Kalır": the part after the first comma takes the accent colour, as on the home page.
        [$lead, $accent] = array_pad(explode(',', (string) $values['banner_heading'], 2), 2, null);
        $image = $values['banner_image'];

        return [
            'enabled' => (bool) $values['enabled'],
            'name' => $values['name'],
            'title' => $values['title'],
            'company' => $values['company'],
            'company_line' => $values['company_line'],
            'address' => $values['address'],
            'contacts' => $contacts,
            'show_banner' => (bool) $values['show_banner'],
            'banner_lead' => $accent === null ? $lead : $lead.',',
            'banner_accent' => $accent === null ? null : trim($accent),
            'banner_text' => $values['banner_text'],
            'banner_button' => $values['banner_button'],
            'banner_url' => str_starts_with((string) $values['banner_url'], 'https://') ? $values['banner_url'] : self::siteUrl('teklif'),
            'banner_image' => is_string($image) && str_starts_with($image, self::DIRECTORY.'/') && is_file(storage_path('app/public/'.$image)) ? $image : null,
        ];
    }

    /** Built from APP_URL so a forged Host header cannot change the links in a mail. */
    public static function siteUrl(string $path): string
    {
        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }
}
