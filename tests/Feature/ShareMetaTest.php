<?php

namespace Tests\Feature;

use Azuriom\Plugin\Forum\Models\Discussion;
use Azuriom\Plugin\Forum\Models\Forum;
use Azuriom\Support\SettingsRepository;
use Illuminate\Http\Request;
use Tests\TestCase;

class ShareMetaTest extends TestCase
{
    private function renderShare(string $path, string $title, string $description = '', array $data = [], string $name = ''): string
    {
        $this->app->instance(SettingsRepository::class, new SettingsRepository(collect(['name' => 'Liberty Paris'])));
        $this->app->instance('request', Request::create('https://libertyparis-rp.fr'.$path));
        $route = (new \Illuminate\Routing\Route('GET', $path, fn () => null))->name($name);
        request()->setRouteResolver(fn () => $route);
        view()->startSection('title', $title);
        view()->startSection('description', $description);

        return view('elements.share', $data)->render();
    }

    public function test_forum_metadata_depends_on_the_displayed_resource(): void
    {
        (require base_path('vendor/autoload.php'))->addPsr4('Azuriom\\Plugin\\Forum\\', base_path('plugins/forum/src'));
        $forum = (new Forum())->setRelation('discussions', collect())->setRelation('forums', collect());
        $discussion = (new Discussion())->setRelation('forum', $forum);
        foreach ([false, true] as $private) {
            $forum->is_private = $private;
            $home = $this->renderShare('/forum', 'Forum', '', compact('forum', 'discussion'), 'forum.home');
            $this->assertStringContainsString('partage-v2.jpg', $home);
            $this->assertStringContainsString('rel="canonical"', $home);
            $this->assertStringNotContainsString('noindex', $home);
            $show = $this->renderShare('/forum/test', 'Test', '', compact('forum'), 'forum.show');
            $this->assertStringContainsString('noindex', $show);
            $topic = $this->renderShare('/forum/discussions/1', 'Sujet', '', compact('discussion', 'forum'), 'forum.discussions.show');
            $this->assertSame($private, str_contains($topic, 'noindex'));
            $forum->setRelation('discussions', collect([$discussion]));
        }
        $this->assertStringContainsString('noindex', $this->renderShare('/forum/users/1', 'Profil'));
    }

    public function test_guides_have_distinct_metadata(): void
    {
        $guides = config('liberty-guides');
        $this->assertSame(4, count(array_unique(array_column($guides, 'title'))));
        $this->assertSame(4, count(array_unique(array_column($guides, 'description'))));
        foreach ($guides as $slug => $guide) {
            $html = $this->renderShare('/'.$slug, $guide['title'], $guide['description']);
            $this->assertStringContainsString('<title>'.e($guide['title']).' | Liberty Paris</title>', $html);
            $this->assertStringContainsString('content="'.e($guide['description']).'"', $html);
            $this->assertStringContainsString('rel="canonical" href="'.url('/'.$slug).'"', $html);
            $this->assertStringNotContainsString('noindex', $html);
        }
    }

    public function test_guide_has_its_own_canonical_url(): void
    {
        $guide = config('liberty-guides.metiers');
        $html = $this->renderShare('/metiers', $guide['title'], $guide['description']);
        $this->assertStringContainsString('rel="canonical" href="https://libertyparis-rp.fr/metiers"', $html);
        $this->assertStringContainsString($guide['description'], $html);
    }

    public function test_home_and_public_pages(): void
    {
        $home = $this->renderShare('/?utm_source=discord', 'Accueil');
        $this->assertStringContainsString('Serveur Garry’s Mod RP français', $home);
        $this->assertStringContainsString('summary_large_image', $home);
        $this->assertStringContainsString('https://libertyparis-rp.fr/assets/libertyparis/media/partage-v3.jpg', $home);
        $this->assertStringContainsString('Logo Liberty Paris sur fond bleu nuit', $home);
        $image = public_path('assets/libertyparis/media/partage-v3.jpg');
        $this->assertSame([1200, 630], array_slice(getimagesize($image), 0, 2));
        $this->assertStringNotContainsString('utm_source', $home);
        $this->assertStringContainsString('rel="canonical"', $home);
        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $home, $match);
        $website = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('WebSite', $website['@type']);
        $this->assertSame('https://libertyparis-rp.fr', $website['url']);
        $this->assertStringContainsString('réponses aux questions', $this->renderShare('/faq', 'FAQ'));
    }

    public function test_page_metadata_is_preserved_and_escaped(): void
    {
        $html = $this->renderShare('/reglement?test=1', 'A & B', 'Règles "RP" <script>alert</script>');
        $this->assertStringContainsString('content="A &amp; B | Liberty Paris"', $html);
        $this->assertStringContainsString('Règles &quot;RP&quot;', $html);
        $this->assertStringContainsString('content="https://libertyparis-rp.fr/reglement"', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    public function test_search_and_pagination(): void
    {
        $search = $this->renderShare('/wiki/search?q=vip', 'Recherche');
        $this->assertStringContainsString('content="noindex"', $search);
        $this->assertStringNotContainsString('rel="canonical"', $search);
        $forum = $this->renderShare('/forum/discussions/4?page=2&utm_source=discord', 'Discussion');
        $this->assertStringContainsString('href="https://libertyparis-rp.fr/forum/discussions/4?page=2"', $forum);
    }

    public function test_private_url_is_not_shared(): void
    {
        $html = $this->renderShare('/user/reset/secret?signature=secret', 'secret', 'secret');
        $this->assertStringNotContainsString('secret', $html);
        $this->assertStringContainsString('content="noindex"', $html);
        $this->assertStringNotContainsString('rel="canonical"', $html);
    }
}
