<?php

namespace Azuriom\Support;

use Azuriom\Models\Server;
use Illuminate\Support\Facades\Cache;

class ServerActivity
{
    public static function snapshot(Server $server): array
    {
        $data = $server->getData();
        $players = $data['players'] ?? null;
        $capacity = $data['max_players'] ?? 0;
        $free = max(0, $capacity - $players);
        $city = $data['city'] ?? null;

        return [
            'players' => $players,
            'capacity' => $capacity,
            'available' => trans_choice('theme::theme.server.available', $free, ['count' => $free]),
            'map' => is_string($data['map'] ?? null) ? $data['map'] : null,
            'uptime' => isset($data['uptime']) ? (int) $data['uptime'] : null,
            'city' => is_array($city) ? [
                'police' => (int) ($city['police'] ?? 0),
                'fire' => (int) ($city['fire'] ?? 0),
                'transport' => (int) ($city['transport'] ?? 0),
            ] : null,
            ...self::history($server),
        ];
    }

    private static function history(Server $server): array
    {
        return Cache::remember('lp.activity.'.$server->id, 300, function () use ($server) {
            $now = now()->timestamp;
            $points = $server->stats()
                ->where('created_at', '>=', now()->subHours(720))
                ->orderBy('created_at')
                ->get(['created_at', 'players'])
                ->map(fn ($row) => [$row->created_at->timestamp, $row->players]);

            $week = $points->filter(fn ($point) => $point[0] >= $now - 604800);
            $day = $week->filter(fn ($point) => $point[0] >= $now - 86400);

            return [
                'record' => $server->stats()->max('players'),
                'peak' => $day->max('1'),
                'average' => $week->isEmpty() ? null : round($week->avg('1'), 1),
                'points' => $points->all(),
                'end' => $now,
            ];
        });
    }
}
