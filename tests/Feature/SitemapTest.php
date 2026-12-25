<?php

namespace Tests\Feature;

use Azuriom\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_only_public_pages_and_published_news_are_listed(): void
    {
        config(['database.default' => 'sitemap', 'database.connections.sitemap' => [
            'driver' => 'sqlite', 'database' => ':memory:',
        ]]);
        DB::unprepared("CREATE TABLE pages(id INTEGER, slug TEXT, is_enabled INT);
            CREATE TABLE roles(id INTEGER);
            CREATE TABLE page_role(page_id INTEGER, role_id INTEGER);
            CREATE TABLE posts(slug TEXT, published_at TEXT);
            INSERT INTO pages VALUES(1,'reglement',1),(2,'prive',1),(3,'brouillon',0);
            INSERT INTO roles VALUES(1);
            INSERT INTO page_role VALUES(2,1);
            INSERT INTO posts VALUES('annonce','2020-01-01'),('futur','2999-01-01')");

        $this->assertSame(url('/sitemap.xml'), route('sitemap'));
        $response = (new SitemapController())();
        $xml = simplexml_load_string($response->getContent());
        $urls = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
        $this->assertContains(url('/reglement'), $urls);
        $this->assertContains(url('/news/annonce'), $urls);
        $this->assertNotContains(url('/prive'), $urls);
        $this->assertNotContains(url('/brouillon'), $urls);
        $this->assertNotContains(url('/news/futur'), $urls);
    }
}
