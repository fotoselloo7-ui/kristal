<?php

namespace App\Providers;

use App\Models\Content;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\SiteRedirect;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\ActivityObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach ([Content::class, SiteRedirect::class, SiteSetting::class, MediaAsset::class, Inquiry::class, User::class] as $model) {
            $model::observe(ActivityObserver::class);
        }
    }
}
