<?php

namespace App\Support;

use App\Models\SiteSetting;

final class MapSettings
{
    public const KEY = 'map';

    public const EMBED_PATTERN = '~^https://www\.google\.com/maps/embed\?pb=[A-Za-z0-9!._%:*()+\-]+$~D';

    public const LINK_PATTERN = '~^https://(?:www\.google\.com/maps[/?]|maps\.google\.com/|maps\.app\.goo\.gl/|g\.page/)[^\s"\'<>]*$~D';

    public const PLACE_ID_PATTERN = '~^[A-Za-z0-9_-]{20,255}$~D';

    private const BUSINESS = 'Kristal GROUP Endüstriyel Soğutma & Proje Taahhüt Ltd Şti';

    public static function defaults(): array
    {
        return [
            'embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3207.2823579583974!2d32.08786827680806!3d36.49904567233456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dc9b5c02b1439f%3A0xd864b5bd13678e8!2sKristal%20GROUP%20End%C3%BCstriyel%20So%C4%9Futma%20%26%20Proje%20Taahh%C3%BCt%20Ltd%20%C5%9Eti!5e0!3m2!1str!2str!4v1796889100604!5m2!1str!2str',
            // Customer ID taken from the second half of the embed feature ID (0x0d864b5bd13678e8).
            'business_url' => 'https://www.google.com/maps?cid='.hexdec('0d864b5bd13678e8'),
            'place_id' => null,
            'title' => 'Kristal Group konumu – Google Haritalar',
            'show_home' => true,
            'show_contact' => true,
            'height' => 380,
            'height_mobile' => 270,
        ];
    }

    public static function current(bool $offline = false): array
    {
        $saved = $offline ? [] : (SiteSetting::where('key', self::KEY)->value('value') ?? []);
        $map = array_replace(self::defaults(), array_intersect_key($saved, self::defaults()));
        // Stored values are re-checked so a damaged record can never inject another frame source.
        if (! self::matches(self::EMBED_PATTERN, $map['embed_url'])) {
            $map['embed_url'] = null;
        }
        if (! self::matches(self::LINK_PATTERN, $map['business_url'])) {
            $map['business_url'] = self::defaults()['business_url'];
        }
        if (! self::matches(self::PLACE_ID_PATTERN, $map['place_id'])) {
            $map['place_id'] = null;
        }
        $map['height'] = min(480, max(300, (int) $map['height']));
        $map['height_mobile'] = min(340, max(220, (int) $map['height_mobile']));
        $map['directions_url'] = 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode(self::BUSINESS)
            .($map['place_id'] ? '&destination_place_id='.rawurlencode($map['place_id']) : '');
        $map['tiles'] = self::tiles($map['embed_url']);

        return $map;
    }

    /**
     * Street map tiles around the embedded location, as pixel offsets from the middle of the frame.
     * Phones show these instead of the Google frame, which Chrome's device emulation draws at the wrong size.
     */
    private static function tiles(?string $embed): array
    {
        if (! $embed || ! preg_match('~!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)~', $embed, $match)) {
            return [];
        }
        [$lng, $lat] = [(float) $match[1], (float) $match[2]];
        if (abs($lat) > 85 || abs($lng) > 180) {
            return [];
        }
        $zoom = 16;
        $px = ($lng + 180) / 360 * 2 ** $zoom * 256;
        $py = (1 - asinh(tan(deg2rad($lat))) / M_PI) / 2 * 2 ** $zoom * 256;
        $tiles = [];
        // Covers frames up to 799px wide and 340px tall.
        for ($x = (int) floor(($px - 400) / 256); $x <= (int) floor(($px + 400) / 256); $x++) {
            for ($y = (int) floor(($py - 170) / 256); $y <= (int) floor(($py + 170) / 256); $y++) {
                $tiles[] = ['url' => "https://tile.openstreetmap.org/{$zoom}/{$x}/{$y}.png", 'left' => (int) round($x * 256 - $px), 'top' => (int) round($y * 256 - $py)];
            }
        }

        return $tiles;
    }

    private static function matches(string $pattern, mixed $value): bool
    {
        return is_string($value) && preg_match($pattern, $value) === 1;
    }
}
