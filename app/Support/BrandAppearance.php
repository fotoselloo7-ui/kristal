<?php

namespace App\Support;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

final class BrandAppearance
{
    public const SETTING_KEY = 'brand_appearance';
    public const COLOR_PATTERN = '/^#[0-9a-f]{6}$/iD';

    public const DEFAULT_IMAGES = [
        'header_logo' => 'site/images/logo.webp',
        'footer_logo' => 'site/images/logo.webp',
        'favicon' => 'site/images/favicon.webp',
    ];

    public const IMAGE_LABELS = [
        'header_logo' => 'Header logosu',
        'footer_logo' => 'Footer logosu',
        'favicon' => 'Favicon',
        'admin_logo' => 'Admin paneli logosu',
    ];

    public const COLOR_LABELS = [
        'header_background' => 'Header arka planı',
        'topbar_background' => 'Üst iletişim barı arka planı',
        'footer_background' => 'Footer arka planı',
        'site_background' => 'Site ana arka planı',
        'accent' => 'Ana vurgu',
        'button_background' => 'Birincil buton arka planı',
        'button_text' => 'Birincil buton metni',
        'button_outline' => 'Çerçeveli buton kenarlığı',
        'button_outline_text' => 'Çerçeveli buton metni',
    ];

    public const LOGO_SIZES = [
        'desktop_width' => ['Masaüstü genişliği', 64, 480],
        'desktop_height' => ['Masaüstü yüksekliği', 20, 160],
        'mobile_width' => ['Mobil genişliği', 56, 220],
        'mobile_height' => ['Mobil yüksekliği', 18, 100],
    ];

    public function __construct(private readonly array $values = [])
    {
    }

    public static function current(): self
    {
        return new self(SiteSetting::where('key', self::SETTING_KEY)->value('value') ?? []);
    }

    public static function directory(string $key): string
    {
        return 'cms/branding/'.$key;
    }

    public static function isManagedImage(string $key, mixed $path): bool
    {
        return array_key_exists($key, self::IMAGE_LABELS) && is_string($path)
            && preg_match('~^'.self::directory($key).'/[0-9a-z-]+\.(?:png|webp|jpe?g)$~iD', $path) === 1;
    }

    public function customImage(string $key): ?string
    {
        $path = $this->values[$key] ?? null;
        if (! self::isManagedImage($key, $path)) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($path) ? $disk->url($path) : null;
    }

    public function siteCss(): string
    {
        $variables = [];
        foreach (array_keys(self::COLOR_LABELS) as $key) {
            $color = $this->values[$key] ?? null;
            if (! is_string($color) || preg_match(self::COLOR_PATTERN, $color) !== 1) {
                continue;
            }

            $variables[] = self::property($key).':'.$color;
            if (str_ends_with($key, '_background')) {
                $surface = substr($key, 0, -strlen('_background'));
                $text = $this->values[$surface.'_text'] ?? null;
                if (! is_string($text) || preg_match(self::COLOR_PATTERN, $text) !== 1) {
                    $variables[] = self::property($surface.'_text').':'.self::contrastText($color);
                }
                if (in_array($surface, ['header', 'topbar', 'footer'], true)) {
                    $variables[] = self::property($surface.'_gradient').':none';
                }
            }
        }

        $accent = $this->values['accent'] ?? null;
        if (is_string($accent) && preg_match(self::COLOR_PATTERN, $accent) === 1
            && empty($this->values['button_background']) && empty($this->values['button_text'])) {
            $variables[] = self::property('button_text').':'.self::contrastText($accent);
        }

        return implode(';', [
            ...$variables,
            ...$this->sizeVariables('header_logo'),
            ...$this->sizeVariables('footer_logo'),
        ]);
    }

    public function panelCss(): string
    {
        return implode(';', $this->sizeVariables('admin_logo'));
    }

    private function sizeVariables(string $logo): array
    {
        $variables = [];
        foreach (self::LOGO_SIZES as $suffix => [, $minimum, $maximum]) {
            $key = "{$logo}_{$suffix}";
            $pixels = filter_var($this->values[$key] ?? null, FILTER_VALIDATE_INT);
            if ($pixels !== false && $pixels >= $minimum && $pixels <= $maximum) {
                $variables[] = self::property($key).':'.$pixels.'px';
            }
        }

        return $variables;
    }

    private static function property(string $key): string
    {
        return '--brand-'.str_replace('_', '-', $key);
    }

    private static function contrastText(string $background): string
    {
        $channels = array_map(fn (string $channel): float => hexdec($channel) / 255, str_split(substr($background, 1), 2));
        [$red, $green, $blue] = array_map(
            fn (float $channel): float => $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4,
            $channels,
        );

        return (0.2126 * $red + 0.7152 * $green + 0.0722 * $blue) > 0.179 ? '#071019' : '#ffffff';
    }
}
