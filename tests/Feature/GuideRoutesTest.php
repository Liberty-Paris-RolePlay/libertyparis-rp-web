<?php

namespace Tests\Feature;

use Azuriom\Games\Steam\SteamGame;
use Azuriom\Support\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_aurora_and_wiki_link_to_the_four_public_guides(): void
    {
        $this->app->instance(SettingsRepository::class, new SettingsRepository(collect([
            'name' => 'Liberty Paris',
            'themes.config.aurora' => json_decode(file_get_contents(resource_path('themes/aurora/config.json')), true),
        ])));
        $this->app->instance('game', SteamGame::forName('gmod', 'GMod'));
        themes()->loadTheme('aurora');

        $home = $this->get('/')->assertOk();
        $wiki = $this->get('/wiki')->assertOk();
        $map = $this->get('/sitemap.xml')->assertOk();
        foreach (['rejoindre', 'metiers', 'services-publics', 'carte-paris'] as $slug) {
            $guide = config('liberty-guides.'.$slug);
            $url = url('/'.$slug);
            $home->assertSee('href="'.$url.'"', false);
            $wiki->assertSee('href="'.$url.'"', false);
            $map->assertSee('<loc>'.$url.'</loc>', false);
            $response = $this->get('/'.$slug)->assertOk()
                ->assertSee('<title>'.e($guide['title']).' | Liberty Paris</title>', false)
                ->assertSee('<meta name="description" content="'.e($guide['description']).'">', false)
                ->assertSee('rel="canonical" href="'.$url.'"', false)
                ->assertSee('<h1>'.e($guide['title']).'</h1>', false)
                ->assertDontSee('noindex');
            $this->assertSame(1, substr_count($response->getContent(), '<h1'));
        }
        $this->get('/guide-inconnu-123456')->assertNotFound();
    }
}
