<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()->view('site.sitemap', [
            'urls' => [
                route('home'),
                route('product'),
                route('contact'),
                route('privacy'),
                route('terms'),
            ],
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
