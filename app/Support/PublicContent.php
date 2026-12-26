<?php

namespace Azuriom\Support;

use Azuriom\Models\Page;
use Azuriom\Models\Post;
use Azuriom\Plugin\Forum\Models\Discussion;
use Azuriom\Plugin\Wiki\Models\Page as WikiPage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

final class PublicContent
{
    // Écarter les brouillons très courts sans dépendre de leur titre.
    public static function hasText(?string $html): bool
    {
        return Str::length(Str::squish(html_entity_decode(strip_tags((string) $html)))) >= 80;
    }

    public static function urls(): array
    {
        $urls = [route('home') => null];
        foreach (array_keys(config('liberty-guides')) as $slug) {
            $urls[route('guides.'.$slug)] = null;
        }
        foreach (['forum.home', 'faq.index', 'wiki.index', 'gallery.home', 'staff.index'] as $name) {
            if (Route::has($name)) {
                $urls[route($name)] = null;
            }
        }

        foreach (Page::enabled()->doesntHave('roles')->get(['slug', 'updated_at']) as $page) {
            $urls[route('pages.show', ['path' => $page->slug])] = $page->updated_at?->toAtomString();
        }
        foreach (Post::published()->get(['slug', 'published_at', 'updated_at']) as $post) {
            $urls[route('posts.index')] = null;
            $urls[route('posts.show', ['post' => $post->slug])] = max($post->updated_at, $post->published_at)->toAtomString();
        }

        if (Route::has('wiki.pages.show')) {
            $pages = WikiPage::with('category')->whereHas('category', fn ($query) => $query->where('is_enabled', true));
            foreach ($pages->lazyById() as $page) {
                if ($page->category->roles === null && self::hasText($page->content)) {
                    $urls[route('wiki.pages.show', [$page->category->slug, $page->slug])] = $page->updated_at?->toAtomString();
                }
            }
        }

        if (Route::has('forum.discussions.show')) {
            $topics = Discussion::whereHas('forum', fn ($forum) => $forum
                ->where('is_private', false)
                // ForumPolicy treats SQL NULL and JSON null as unrestricted.
                ->where(fn ($roles) => $roles->whereNull('roles')->orWhere('roles', 'null')))
                ->with(['posts' => fn ($posts) => $posts->select('id', 'discussion_id', 'content')
                    ->orderBy('id')->limit(1)])
                ->withMax('posts', 'updated_at');
            foreach ($topics->lazyById() as $topic) {
                if (! self::hasText($topic->posts->first()?->content)) {
                    continue;
                }

                $last = max($topic->getRawOriginal('updated_at'), $topic->posts_max_updated_at);
                $urls[route('forum.discussions.show', $topic)] = $last ? substr($last, 0, 10) : null;
            }
        }

        return $urls;
    }
}
