<?php

namespace App\Http\Controllers;

use App\Support\SiteMetrics;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class SiteMetricsController
{
    public function __invoke(Request $request): Response
    {
        abort_unless(config('kristal.metrics_enabled'), 404);
        $event = $request->validate(['event' => ['required', 'in:grant,revoke,pageviews,phone,whatsapp,quote,contact']])['event'];
        if ($event === 'grant' || $event === 'revoke') {
            $request->session()->put('site_metrics_consent', $event === 'grant' && $request->header('Sec-GPC') !== '1');
        } else {
            abort_unless(SiteMetrics::allowed($request), 403);
            SiteMetrics::record($request, $event);
        }

        return response()->noContent(headers: ['Cache-Control' => 'no-store']);
    }
}
