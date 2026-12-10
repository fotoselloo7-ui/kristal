<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // The marker prevents a later deployment from restoring deliberately deleted content.
            $settings = SiteSetting::firstOrCreate(['key' => 'identity'], ['value' => KristalContent::settings()]);
            if (! $settings->wasRecentlyCreated && SiteSetting::where('key', 'initial_content_installed')->exists()) {
                return;
            }

            foreach (KristalContent::records() as $record) {
                $key = array_intersect_key($record, array_flip(['type', 'locale', 'slug']));
                Content::firstOrCreate($key, $record);
            }
            KristalPages::link();
            SiteSetting::firstOrCreate(['key' => 'seo_pages'], ['value' => KristalContent::staticSeo()]);
            SiteSetting::firstOrCreate(['key' => 'initial_content_installed'], ['value' => ['installed' => true]]);
            $this->call(LegacyRedirectSeeder::class);
        });
    }
}
