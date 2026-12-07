<?php

namespace App\Http\Middleware;

use App\Models\SiteRedirect;
use App\Support\Site;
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
            if ($destination !== null && (new Site())->publicPaths()->contains($destination)) {
                return redirect()->to($destination, 301);
            }
        } catch (QueryException) {
            return $response;
        }

        return $response;
    }
}
