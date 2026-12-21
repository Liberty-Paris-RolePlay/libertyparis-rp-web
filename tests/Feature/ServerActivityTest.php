<?php

namespace Tests\Feature;

use Azuriom\Models\Server;
use Azuriom\Support\ServerActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
