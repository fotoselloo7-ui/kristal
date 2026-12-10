<?php

namespace App\Http\Controllers;

use App\Support\GoogleReviews;
use App\Support\Site;
use Illuminate\Http\Response;

/** HTML fragment loaded when the review section scrolls into view; never cached. */
final class GoogleReviewsController
{
    public function __invoke(): Response
    {
        $data = GoogleReviews::fetch('tr');
        if ($data === null || $data['reviews'] === []) {
            return response()->noContent(headers: ['Cache-Control' => 'no-store']);
        }

        return response()->view('site.reviews-list', ['site' => new Site, 'data' => $data])
            ->header('Cache-Control', 'no-store, private')->header('X-Robots-Tag', 'noindex');
    }
}
