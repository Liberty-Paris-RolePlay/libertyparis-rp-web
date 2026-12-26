<?php

namespace Tests\Feature;

use Azuriom\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_wiki_placeholder_is_not_an_article(): void
    {
        $this->assertFalse(\Azuriom\Support\PublicContent::hasText('<p>Bonjour</p>'));
        $this->assertTrue(\Azuriom\Support\PublicContent::hasText(str_repeat('Texte public. ', 10)));
    }

    public function test_only_public_pages_and_published_news_are_listed(): void
    {
        config(['database.default' => 'sitemap', 'database.connections.sitemap' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        DB::unprepared("CREATE TABLE pages(id INTEGER, slug TEXT, is_enabled INT, updated_at TEXT);
            CREATE TABLE roles(id INTEGER);
            CREATE TABLE page_role(page_id INTEGER, role_id INTEGER);
            CREATE TABLE posts(slug TEXT, published_at TEXT, updated_at TEXT);
            CREATE TABLE wiki_categories(id INTEGER, slug TEXT, roles TEXT, is_enabled INT);
            CREATE TABLE wiki_pages(id INTEGER, category_id INT, slug TEXT, content TEXT, updated_at TEXT);
            CREATE TABLE forum_forums(id INTEGER, roles TEXT, is_private INT);
            CREATE TABLE forum_discussions(id INTEGER, forum_id INT, title TEXT, updated_at TEXT);
            CREATE TABLE forum_posts(id INTEGER, discussion_id INT, content TEXT, updated_at TEXT);
            INSERT INTO wiki_categories VALUES(1,'guides',NULL,1),(2,'interne','[2]',1);
            INSERT INTO wiki_pages VALUES(1,1,'taxi',hex(zeroblob(55)),NULL),(2,2,'prive',hex(zeroblob(55)),NULL);
            INSERT INTO forum_forums VALUES(1,NULL,0),(2,NULL,1),(3,'null',0),(4,'[2]',0);
            INSERT INTO forum_discussions VALUES(1,1,'Bienvenue',NULL),(2,2,'Interne',NULL),
                (3,3,'Public',NULL),(4,4,'Restreint',NULL),(5,1,'Vide',NULL),(6,1,'Court',NULL),(7,1,'Absent',NULL);
            INSERT INTO forum_posts VALUES(1,1,hex(zeroblob(55)),'2026-03-03 14:15:16'),(2,2,hex(zeroblob(55)),NULL),
                (3,3,hex(zeroblob(55)),NULL),(4,4,hex(zeroblob(55)),NULL),(5,5,'<p>&nbsp;</p>',NULL),(6,6,'Salut',NULL);
            INSERT INTO pages VALUES(1,'reglement',1,'2026-01-02'),(2,'prive',1,NULL),(3,'brouillon',0,NULL);
            INSERT INTO roles VALUES(1);
            INSERT INTO page_role VALUES(2,1);
            INSERT INTO posts VALUES('annonce','2020-01-01',NULL),('futur','2999-01-01',NULL)");

        $this->assertSame(url('/sitemap.xml'), route('sitemap'));
        $response = (new SitemapController())();
        $xml = simplexml_load_string($response->getContent());
        $urls = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
        $this->assertContains(url('/reglement'), $urls);
        foreach (config('liberty-guides') as $slug => $guide) {
            $this->assertContains(url('/'.$slug), $urls);
            $this->assertSame(url('/'.$slug), route('guides.'.$slug));
            $this->assertNotEmpty($guide['sections']);
        }
        if (app('router')->has('wiki.pages.show')) {
            $this->assertContains(url('/wiki/guides/taxi'), $urls);
            $this->assertNotContains(url('/wiki/interne/prive'), $urls);
        }
        $this->assertTrue(app('router')->has('forum.discussions.show'));
        $this->assertContains(url('/forum/discussions/1/bienvenue'), $urls);
        $this->assertContains(url('/forum/discussions/3/public'), $urls);
        foreach (['2/interne', '4/restreint', '5/vide', '6/court', '7/absent'] as $path) {
            $this->assertNotContains(url('/forum/discussions/'.$path), $urls);
        }
        $this->assertContains(url('/news/annonce'), $urls);
        $this->assertNotContains(url('/prive'), $urls);
        $this->assertNotContains(url('/brouillon'), $urls);
        $this->assertNotContains(url('/news/futur'), $urls);
        $this->assertStringContainsString('<lastmod>2026-01-02', $response->getContent());
        DB::delete('DELETE FROM posts');
        $this->assertStringNotContainsString('<loc>'.url('/news').'</loc>', (new SitemapController())()->getContent());
    }
}
