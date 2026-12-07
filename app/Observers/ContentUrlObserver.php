<?php

namespace App\Observers;

use App\Models\Content;
use App\Models\SiteRedirect;
use App\Support\Site;
use App\Support\SiteSeo;

final class ContentUrlObserver
{
    public function updated(Content $content): void
    {
        if (! $content->wasChanged('slug') || $content->locale !== 'tr' || ! in_array($content->type, SiteSeo::types(), true)) {
            return;
        }

        $previous = $content->getOriginal('slug');
        if (str_ends_with($content->type, '-category')) {
            Content::where('type', explode('-', $content->type)[0])->where('locale', 'tr')
                ->where('meta->category', $previous)->update(['meta->category' => $content->slug]);
        }
        if ($content->status !== 'published' && $content->getOriginal('status') !== 'published') {
            return;
        }

        $oldPath = Site::pathFor($content, $previous);
        $newPath = Site::pathFor($content);
        SiteRedirect::where('source', $newPath)->delete();
        SiteRedirect::where('destination', $oldPath)->update(['destination' => $newPath]);
        SiteRedirect::updateOrCreate(['source' => $oldPath], ['destination' => $newPath]);
    }
}
