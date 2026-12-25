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
        $this->assertContains(url('/news/annonce'), $urls);
        $this->assertNotContains(url('/prive'), $urls);
        $this->assertNotContains(url('/brouillon'), $urls);
        $this->assertNotContains(url('/news/futur'), $urls);
        $this->assertStringContainsString('<lastmod>2026-01-02', $response->getContent());
        DB::delete('DELETE FROM posts');
        $this->assertStringNotContainsString('<loc>'.url('/news').'</loc>', (new SitemapController())()->getContent());
    }
}
