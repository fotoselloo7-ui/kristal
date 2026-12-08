<?php

namespace App\Providers;

use App\Contracts\LicenseAdapter;
use App\Models\Content;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\SiteRedirect;
use App\Models\SiteSetting;
use App\Models\User;
use App\Observers\ActivityObserver;
use App\Observers\ContentUrlObserver;
use App\Support\NetveraLicense;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(NetveraLicense::class);
        $this->app->alias(NetveraLicense::class, LicenseAdapter::class);
    }

    public function boot(): void
    {
        Content::observe(ContentUrlObserver::class);
        foreach ([Content::class, SiteRedirect::class, SiteSetting::class, MediaAsset::class, Inquiry::class, User::class] as $model) {
            $model::observe(ActivityObserver::class);
        }
    }
}
