<?php

namespace Azuriom\Http\Controllers;

use Azuriom\Models\Page;
use Azuriom\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [route('home'), route('posts.index')];
        foreach (['forum.home', 'faq.index', 'wiki.index', 'gallery.home', 'staff.index'] as $name) {
            if (Route::has($name)) {
                $urls[] = route($name);
            }
        }

        foreach (Page::enabled()->doesntHave('roles')->pluck('slug') as $slug) {
            $urls[] = route('pages.show', ['path' => $slug]);
        }
        foreach (Post::published()->pluck('slug') as $slug) {
            $urls[] = route('posts.show', ['post' => $slug]);
        }

        return response()->view('sitemap', ['urls' => array_unique($urls)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
