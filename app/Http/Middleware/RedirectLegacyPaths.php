<?php

namespace App\Http\Middleware;

use App\Models\SiteRedirect;
use App\Support\Site;
use App\Support\SiteLanguages;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLegacyPaths
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $path = '/'.$request->path();

        if ($response->getStatusCode() !== 404 || ! in_array($request->method(), ['GET', 'HEAD'], true)
            || ! Site::internalPath($path) || $request->is('admin', 'admin/*', 'onizleme/*', 'kurulum')) {
            return $response;
        }

        try {
            $destination = SiteRedirect::where('source', $path)->value('destination');
            if ($destination !== null && self::published($destination)) {
                return redirect()->to($destination, 301);
            }
        } catch (QueryException) {
            return $response;
        }

        return $response;
    }

    public static function published(string $path): bool
    {
        if (preg_match('~^/([a-z]{2})(?:/(.*))?$~D', $path, $match)) {
            $languages = SiteLanguages::all();
            $language = $languages[$match[1]] ?? null;
            if (! $language || $match[1] === 'tr' || ! SiteLanguages::published($match[1], $language)) {
                return false;
            }
            $logical = SiteLanguages::logical($match[2] ?? '', $match[1], $language);

            return $logical !== null && (new Site(locale: $match[1], languages: $languages))->publicPaths()->contains($logical);
        }

        return (new Site())->publicPaths()->contains($path);
    }
}
