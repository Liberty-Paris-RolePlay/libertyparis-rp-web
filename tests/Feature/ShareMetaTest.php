<?php

namespace Tests\Feature;

use Azuriom\Support\SettingsRepository;
use Illuminate\Http\Request;
use Tests\TestCase;

class ShareMetaTest extends TestCase
{
    private function renderShare(string $path, string $title, string $description = ''): string
    {
        $this->app->instance(SettingsRepository::class, new SettingsRepository(collect(['name' => 'Liberty Paris'])));
        $this->app->instance('request', Request::create('https://libertyparis-rp.fr'.$path));
        view()->startSection('title', $title);
        view()->startSection('description', $description);

        return view('elements.share')->render();
    }

    public function test_home_and_public_pages(): void
    {
        $home = $this->renderShare('/?token=private', 'Accueil');
        $this->assertStringContainsString('Liberty Paris — Garry’s Mod', $home);
        $this->assertStringContainsString('summary_large_image', $home);
        $this->assertStringContainsString('https://libertyparis-rp.fr/storage/img/banniere.png', $home);
        $this->assertStringNotContainsString('token=', $home);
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

    public function test_private_url_is_not_shared(): void
    {
        $html = $this->renderShare('/user/reset/secret?signature=secret', 'secret', 'secret');
        $this->assertStringNotContainsString('secret', $html);
    }
}
