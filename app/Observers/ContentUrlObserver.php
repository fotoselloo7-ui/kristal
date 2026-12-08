<?php

namespace App\Observers;

use App\Models\Content;
use App\Models\SiteRedirect;
use App\Support\Site;
use App\Support\SiteSeo;
use App\Support\SiteLanguages;

final class ContentUrlObserver
{
    public function updated(Content $content): void
    {
        if (! $content->wasChanged('slug') || ! in_array($content->type, SiteSeo::types(), true)) {
            return;
        }

        $previous = $content->getOriginal('slug');
        if (str_ends_with($content->type, '-category')) {
            Content::where('type', explode('-', $content->type)[0])->where('locale', $content->locale)
                ->where('meta->category', $previous)->update(['meta->category' => $content->slug]);
        }
        if ($content->status !== 'published' && $content->getOriginal('status') !== 'published') {
            return;
        }

        $language = SiteLanguages::all()[$content->locale] ?? [];
        $oldPath = SiteLanguages::path(Site::pathFor($content, $previous), $content->locale, $language);
        $newPath = SiteLanguages::path(Site::pathFor($content), $content->locale, $language);
        SiteRedirect::where('source', $newPath)->delete();
        SiteRedirect::where('destination', $oldPath)->update(['destination' => $newPath]);
        SiteRedirect::updateOrCreate(['source' => $oldPath], ['destination' => $newPath]);
    }
}
