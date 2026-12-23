<?php

namespace Azuriom\Support;

use Azuriom\Models\Server;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ServerActivity
{
    public static function track(Server $server, array $players): void
    {
        $now = now();
        $count = count($players);
        if (! $server->tracking_started_at || $count > $server->player_record) {
            Server::whereKey($server->id)
                ->where(fn ($query) => $query->whereNull('player_record')->orWhere('player_record', '<', $count))
                ->toBase()->update(['player_record' => $count, 'tracking_started_at' => $server->tracking_started_at ?? $now]);
        }

        $visits = [];
        foreach ($players as $uid) {
            if (! is_string($uid) || ! preg_match('/^7656119[0-9]{10}$/D', $uid)) {
                continue;
            }

            $hash = hash_hmac('sha256', $server->id.':'.$uid, config('app.key'));
            $visits[$hash] = [
                'server_id' => $server->id,
                'player_hash' => $hash,
                'first_seen_at' => $now,
                'last_seen_at' => $now,
            ];
        }

        if ($visits) {
            DB::table('server_visits')->upsert(array_values($visits), ['server_id', 'player_hash'], ['last_seen_at']);
        }
    }

    private static function visits(Server $server): array
    {
        if (! $server->tracking_started_at) {
            return ['unique' => null, 'new' => null, 'collecting' => false];
        }

        return Cache::remember('lp.visits.'.$server->id, 60, function () use ($server) {
            $since = now()->subHours(168);
            $collecting = $since->lte($server->tracking_started_at);
            $visits = DB::table('server_visits')->where('server_id', $server->id)
                ->where('last_seen_at', '>=', $since)
                ->selectRaw('COUNT(*) AS total, COUNT(CASE WHEN first_seen_at >= ? THEN 1 END) AS arrivals', [$since])
                ->first();

            return [
                'unique' => (int) $visits->total,
                'new' => $collecting ? null : (int) $visits->arrivals,
                'collecting' => $collecting,
            ];
        });
    }

    private static function hours(Server $server): ?float
    {
        return Cache::remember('lp.hours.'.$server->id, 900, function () use ($server) {
            $previous = null;
            $seconds = null;
            $samples = $server->stats()->select(['players', 'created_at'])->orderBy('created_at')->toBase();

            foreach ($samples->cursor() as $sample) {
                if ($previous) {
                    $gap = strtotime($sample->created_at) - strtotime($previous->created_at);
                    // Do not extrapolate across missing samples or downtime.
                    if ($gap > 0 && $gap <= 25 * 60) {
                        $seconds += $gap * ($previous->players + $sample->players) / 2;
                    }
                }
                $previous = $sample;
            }

            return $seconds === null ? null : round($seconds / 3600, 1);
        });
    }

    public static function snapshot(Server $server): array
    {
        $data = $server->getData();
        $players = $data['players'] ?? null;
        $capacity = $data['max_players'] ?? 0;
        $free = max(0, $capacity - $players);
        $city = $data['city'] ?? null;

        $history = self::history($server);
        $record = max($history['record'], $server->player_record, $players ?: null);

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
            ...$history,
            ...self::visits($server),
            'hours' => self::hours($server),
            'record' => $record === null ? null : (int) $record,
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
