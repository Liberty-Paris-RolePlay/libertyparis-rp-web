<?php

namespace Tests\Feature;

use Azuriom\Http\Controllers\Api\ServerController;
use Azuriom\Models\Server;
use Azuriom\Support\ServerActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class ServerActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_uses_recorded_samples_and_only_public_fields(): void
    {
        $server = Server::create(['name' => 'Paris', 'address' => 'localhost', 'type' => 'azlink']);
        $server->updateData([
            'players' => 3, 'max_players' => 80, 'cpu' => 12,
            'city' => ['police' => 1, 'fire' => 0, 'transport' => 2, 'private' => 'hidden'],
        ]);

        foreach ([800 => 80, 240 => 75, 30 => 55, 2 => 20, 1 => 0] as $hours => $players) {
            $sample = $server->stats()->make(['players' => $players]);
            $sample->created_at = now()->subHours($hours);
            $sample->save();
        }

        $activity = ServerActivity::snapshot($server);
        $this->assertSame(80, $activity['record']);
        $this->assertSame(20, $activity['peak']);
        $this->assertSame(25.0, $activity['average']);
        $this->assertSame([75, 55, 20, 0], array_column($activity['points'], 1));
        $this->assertArrayNotHasKey('cpu', $activity);
        $this->assertArrayNotHasKey('private', $activity['city']);
    }

    public function test_missing_history_is_distinct_from_zero_players(): void
    {
        $server = Server::create(['name' => 'Paris', 'address' => 'localhost', 'type' => 'azlink']);
        $server->updateData(['players' => 0, 'max_players' => 80]);

        $activity = ServerActivity::snapshot($server);
        $this->assertSame(0, $activity['players']);
        $this->assertNull($activity['record']);
        $this->assertNull($activity['peak']);
        $this->assertNull($activity['average']);
        $this->assertSame([], $activity['points']);
    }

    public function test_azlink_tracks_first_and_last_sightings_per_server(): void
    {
        $server = Server::create(['name' => 'Paris', 'address' => 'localhost', 'type' => 'azlink']);
        $other = Server::create(['name' => 'Test', 'address' => 'localhost', 'type' => 'azlink']);
        $server->updateData(['players' => 3]);
        $ids = ['76561198000000001', '76561198000000002', '76561198000000003'];
        $request = Request::create('/api/servers/fetch', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'server-id' => $server->id,
            'platform' => ['type' => 'GMOD'],
            'maxPlayers' => 80,
            'players' => array_map(fn ($uid) => ['uid' => $uid], $ids),
        ]));
        $response = (new ServerController())->fetch($request);
        $this->assertSame(200, $response->status());
        ServerActivity::track($other, [$ids[0]]);
        $first = ServerActivity::snapshot($server->refresh());
        $this->assertSame(3, $first['unique']);
        $this->assertTrue($first['collecting']);
        $this->assertNull($first['new']);
        $this->assertDatabaseMissing('server_visits', ['player_hash' => $ids[0]]);

        $this->travel(8)->days();
        $server->updateData(['players' => 2]);
        ServerActivity::track($server, [$ids[0], '76561198000000004']);
        $activity = ServerActivity::snapshot($server->refresh());
        $this->assertSame(2, $activity['unique']);
        $this->assertSame(1, $activity['new']);
        $this->assertSame(3, $activity['record']);
        $this->assertFalse($activity['collecting']);
        $this->assertStringNotContainsString($ids[0], json_encode($activity));
        $this->assertDatabaseCount('server_visits', 5);
    }

    public function test_hours_use_all_history_but_skip_missing_intervals(): void
    {
        $server = Server::create(['name' => 'Paris', 'address' => 'localhost', 'type' => 'azlink']);
        $server->updateData(['players' => 30]);
        foreach ([50015 => 8, 50000 => 16, 15 => 4, 0 => 20] as $minutes => $count) {
            $sample = $server->stats()->make(['players' => $count]);
            $sample->created_at = now()->subMinutes($minutes);
            $sample->save();
        }

        $activity = ServerActivity::snapshot($server);
        $this->assertSame(6.0, $activity['hours']);
        $this->assertSame(30, $activity['record']);
        $this->assertNull($activity['unique']);
    }
}
