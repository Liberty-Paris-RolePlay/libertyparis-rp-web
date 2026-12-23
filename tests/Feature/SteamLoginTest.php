<?php

namespace Tests\Feature;

use Azuriom\Games\Steam\SteamGame;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use TruckersMP\SteamSocialite\Models\OpenID;
use TruckersMP\SteamSocialite\Providers\SteamProvider;

class SteamLoginTest extends TestCase
{
    use RefreshDatabase;

    public static function proxyCases(): array
    {
        return [
            'valid' => ['https://shop.test', 'https', 'shop.test', 'Réessaie'],
            'other origin' => ['https://other.test', 'https', 'shop.test', 'non validée'],
            'no TLS' => ['https://shop.test', 'http', 'shop.test', 'non validée'],
            'wrong return host' => ['https://shop.test', 'https', 'other.test', 'non validée'],
        ];
    }

    #[DataProvider('proxyCases')]
    public function test_steam_checks_public_callback_behind_proxy(string $origin, string $proto, string $host, string $expected): void
    {
        $this->app->instance('game', SteamGame::forName('gmod', 'GMod'));
        config(['app.url' => $origin]);
        Socialite::shouldReceive('driver')->with('steam')->andReturnUsing(function () {
            return new class(request(), null, 'test', '/user/login/callback') extends SteamProvider {
                protected function getOpenID(): OpenID
                {
                    return new class(self::OPENID_URL) extends OpenID {
                        protected function getHttpClient(): Client
                        {
                            return new Client(['handler' => new MockHandler([new Response(200, [], "is_valid:true\n")])]);
                        }
                    };
                }

                protected function getUserByToken($token): array
                {
                    // Stop just before the profile lookup, without calling Steam.
                    throw new TransferException('profile');
                }
            };
        });

        $query = http_build_query([
            'state' => 'abc',
            'openid.mode' => 'id_res',
            'openid.assoc_handle' => 'test',
            'openid.signed' => 'claimed_id,return_to',
            'openid.sig' => 'test',
            'openid.claimed_id' => 'https://steamcommunity.com/openid/id/76561198000000000',
            'openid.return_to' => "https://{$host}/user/login/callback?state=abc",
            'openid.op_endpoint' => 'https://steamcommunity.com/openid/login',
        ]);
        $this->withSession(['state' => 'abc'])
            ->get('http://shop.test/user/login/callback?'.$query, ['X-Forwarded-Proto' => $proto])
            ->assertSessionHas('error', fn ($error) => str_contains($error, $expected));
        $this->assertGuest();
    }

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
