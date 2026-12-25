<?php

namespace Azuriom\Http\Controllers;

use Azuriom\Support\PublicContent;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()->view('sitemap', ['urls' => PublicContent::urls()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
