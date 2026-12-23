<?php

namespace Tests\Feature;

use Azuriom\Games\Steam\SteamGame;
use GuzzleHttp\Exception\TransferException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SteamLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_real_steam_provider_handles_cancellation(): void
    {
        $this->app->instance('game', SteamGame::forName('gmod', 'GMod'));
        config(['services.steam.client_secret' => 'test']);

        $this->withSession(['state' => 'test-state'])
            ->get('/user/login/callback?state=test-state&openid.mode=cancel')
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', fn ($error) => str_contains($error, 'annulée'));

        $this->assertGuest();
    }

    public static function failures(): array
    {
        return [
            'expired' => ['id_res', new InvalidStateException(), 'non validée'],
            'network' => ['id_res', new TransferException('private'), 'Réessaie'],
        ];
    }

    #[DataProvider('failures')]
    public function test_failed_steam_login_returns_home_as_guest(string $mode, \Exception $failure, string $message): void
    {
        $this->app->instance('game', SteamGame::forName('gmod', 'GMod'));
        Socialite::shouldReceive('driver->user')->once()->andThrow($failure);

        $this->get('/user/login/callback?openid.mode='.$mode)
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', fn ($error) => str_contains($error, $message) && ! str_contains($error, 'private'));

        $this->assertGuest();
    }
}
