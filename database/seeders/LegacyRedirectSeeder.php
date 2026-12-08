<?php

namespace Database\Seeders;

use App\Models\SiteRedirect;
use Illuminate\Database\Seeder;

final class LegacyRedirectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            '/hizli-sogutma-soklama-odalari' => '/hizmetler/soklama',
            '/lojistik-amacli-soguk-odalar' => '/uygulamalar/soguk-zincir',
            '/yas-meyve-sebze-muhafaza-odasi' => '/uygulamalar/gida-tarim-depolama',
        ] as $source => $destination) {
            SiteRedirect::firstOrCreate(compact('source'), compact('destination'));
        }
    }
}
