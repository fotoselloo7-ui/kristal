<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        // Filament and Livewire need inline and evaluated scripts, so the panel keeps only framing rules.
        $panel = $request->is('admin', 'admin/*', 'livewire*', 'kurulum');
        $tracking = config('kristal.analytics_id') || config('kristal.ads_id');
        $google = $tracking ? ' https://www.googletagmanager.com https://*.google-analytics.com https://*.analytics.google.com https://*.doubleclick.net https://www.google.com https://www.googleadservices.com' : '';
        $headers->set('Content-Security-Policy', $panel ? "frame-ancestors 'self'; base-uri 'self'; object-src 'none'" : implode('; ', [
            "default-src 'self'",
            "script-src 'self'".$google,
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: https://*.googleusercontent.com https://tile.openstreetmap.org".$google,
            "font-src 'self'",
            "connect-src 'self'".$google,
            'frame-src https://www.google.com',
            "form-action 'self'",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "object-src 'none'",
        ]));
        if (! config('kristal.indexing') && app()->isProduction()) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
