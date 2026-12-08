<?php

namespace App\Http\Middleware;

use App\Support\NetveraLicense;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RequireSiteLicense
{
    public function __construct(private NetveraLicense $license) {}

    public function handle(Request $request, Closure $next): Response
    {
        $product = $this->license->product();
        if ($product !== null || app()->isProduction()) {
            $host = preg_replace('/^www\./', '', strtolower(rtrim($request->getHost(), '.')));
            if ($product === null || $host !== $this->license->domain() || ! in_array($this->license->check(), ['active', 'grace'], true)) {
                return response('Site geçici olarak kullanılamıyor.', 503, ['Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex']);
            }
        }

        return $next($request);
    }
}
