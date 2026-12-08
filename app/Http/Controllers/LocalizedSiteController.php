<?php

namespace App\Http\Controllers;

use App\Support\Site;
use App\Support\SiteLanguages;
use Illuminate\Http\Request;

final class LocalizedSiteController
{
    public function __invoke(Request $request, InquiryController $inquiries, string $locale, string $localizedPath = '')
    {
        $languages = SiteLanguages::all();
        $language = $languages[$locale] ?? null;
        abort_unless($locale !== 'tr' && $language && SiteLanguages::published($locale, $language), 404);
        $path = SiteLanguages::logical($localizedPath, $locale, $language);
        if ($path === null) {
            return $this->notFound($locale, $languages);
        }
        $site = new Site(path: $path, locale: $locale, languages: $languages);
        $pages = $site->pages();
        if (! $pages->has($path)) {
            return $this->notFound($locale, $languages);
        }
        if ($request->isMethod('POST')) {
            abort_unless(in_array($path, ['/iletisim', '/teklif'], true), 405);
            $request->route()->setParameter('kind', $path === '/teklif' ? 'quote' : 'message');
            $request->attributes->set('inquirySite', $site);

            return $inquiries->store($request);
        }
        if ($path === '/') {
            return SiteController::homeView($site);
        }
        if ($path === '/site-haritasi') {
            return SiteController::directoryView($site);
        }
        if (in_array($path, ['/iletisim', '/teklif'], true)) {
            return SiteController::contactView($site);
        }
        $record = $pages->get($path);
        if ($record && ! str_ends_with($record->type, '-category')) {
            return SiteController::detailView($site, $record);
        }
        $root = explode('/', trim($path, '/'))[0];
        foreach (config('kristal.collections') as $type => [$slug]) {
            if ($root === $slug) {
                return SiteController::collectionView($site, $type, $record?->slug);
            }
        }
        abort(404);
    }

    private function notFound(string $locale, array $languages)
    {
        return response()->view('errors.404', [
            'site' => new Site(path: '/404', locale: $locale, languages: $languages),
        ], 404);
    }
}
