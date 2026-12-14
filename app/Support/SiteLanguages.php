<?php

namespace App\Support;

use App\Models\SiteSetting;

final class SiteLanguages
{
    public const SETTING = 'site_languages';

    public static function defaults(): array
    {
        return [
            'tr' => ['name' => 'Türkçe', 'flag' => 'TR', 'enabled' => true],
            'en' => ['name' => 'English', 'flag' => 'GB', 'enabled' => false],
            'ru' => ['name' => 'Русский', 'flag' => 'RU', 'enabled' => false],
            'de' => ['name' => 'Deutsch', 'flag' => 'DE', 'enabled' => false],
            'ar' => ['name' => 'العربية', 'flag' => 'SA', 'enabled' => false],
        ];
    }

    public static function all(): array
    {
        $custom = SiteSetting::where('key', self::SETTING)->value('value') ?? [];

        return self::combine($custom);
    }

    public static function combine(array $custom): array
    {
        $entries = $custom + self::defaults();
        foreach ($entries as $code => $language) {
            $entries[$code] = array_replace(self::defaults()[$code] ?? [], $language);
        }
        $entries['tr']['enabled'] = true;

        return $entries;
    }

    public static function options(): array
    {
        return array_map(fn (array $language) => $language['name'], self::all());
    }

    public static function dictionary(string $locale, array $custom = []): array
    {
        $file = lang_path($locale.'/site.php');
        $base = preg_match('/^[a-z]{2}$/D', $locale) && is_file($file) ? require $file : [];
        $features = lang_path($locale.'/public-features.php');
        if ($base !== [] && is_file($features)) {
            $base += require $features;
        }

        return array_replace($base, array_filter($custom, fn ($value) => is_string($value) && trim($value) !== ''));
    }

    public static function keys(): array
    {
        return array_keys(self::dictionary('tr'));
    }

    public static function routingKeys(): array
    {
        return ['iletisim', 'teklif', 'site-haritasi', 'kategori', ...array_column(config('kristal.collections'), 0)];
    }

    public static function routeNames(string $locale, array $custom = []): array
    {
        $defaults = match ($locale) {
            'en' => ['contact', 'quote', 'site-map', 'category', 'corporate', 'services', 'products', 'applications', 'projects', 'references', 'blog', 'e-catalog', 'legal'],
            'ru' => ['kontakty', 'zapros', 'karta-sayta', 'kategoriya', 'kompaniya', 'uslugi', 'produkty', 'primenenie', 'proekty', 'rekomendatsii', 'blog', 'katalog', 'pravovaya-informatsiya'],
            'ar' => ['ittisal', 'talab-sir', 'kharitat-al-mawqi', 'fia', 'al-sharika', 'khadamat', 'muntajat', 'tatbiqat', 'mashari', 'omala', 'mudawana', 'catalog', 'qanuni'],
            'de' => ['kontakt', 'angebot', 'sitemap', 'kategorie', 'unternehmen', 'leistungen', 'produkte', 'anwendungen', 'projekte', 'referenzen', 'blog', 'e-katalog', 'rechtliches'],
            default => self::routingKeys(),
        };
        $paths = array_combine(self::routingKeys(), $defaults);

        return $locale === 'tr' ? $paths : array_replace($paths, array_intersect_key($custom, $paths));
    }

    public static function published(string $code, array $language): bool
    {
        return $code === 'tr' || (! empty($language['enabled'])
            && array_diff(self::keys(), array_keys(self::dictionary($code, $language['labels'] ?? []))) === []);
    }

    public static function direction(string $locale): string
    {
        return in_array($locale, ['ar', 'fa', 'he', 'ur'], true) ? 'rtl' : 'ltr';
    }

    public static function path(string $logical, string $locale, array $language): string
    {
        if ($locale === 'tr') {
            return $logical;
        }
        [$route, $anchor] = array_pad(explode('#', $logical, 2), 2, null);
        $parts = $route === '/' ? [] : explode('/', ltrim($route, '/'));
        $names = self::routeNames($locale, $language['routes'] ?? []);
        if (isset($parts[0], $names[$parts[0]])) {
            $parts[0] = $names[$parts[0]];
        }
        if (count($parts) === 3 && $parts[1] === 'kategori') {
            $parts[1] = $names['kategori'];
        }

        return '/'.$locale.($parts ? '/'.implode('/', $parts) : '').($anchor ? '#'.$anchor : '');
    }

    public static function logical(string $path, string $locale, array $language): ?string
    {
        if ($path === '') {
            return '/';
        }
        $parts = explode('/', $path);
        $names = self::routeNames($locale, $language['routes'] ?? []);
        $root = array_search($parts[0], $names, true);
        if ($root === false || $root === 'kategori' || count($parts) > 3) {
            return null;
        }
        $parts[0] = $root;
        if (count($parts) === 3) {
            if ($parts[1] !== $names['kategori']) {
                return null;
            }
            $parts[1] = 'kategori';
        }

        return '/'.implode('/', $parts);
    }
}
