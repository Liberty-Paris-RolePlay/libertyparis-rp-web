<?php

return [
    'fivem' => [
        'id' => 'Cfx.re ID',
        'name' => 'Nombre de usuario',
        'commands' => 'Puedes usar <code>{name}</code> para el nombre de usuario, <code>{id}</code> para el ID, <code>{fivem_id}</code> para Cfx.re ID, <code>{steam_id}</code> para el SteamID 64 y <code>{steam_hex}</code> para el HEX Steam ID',
    ],

    'steam' => [
        'id' => 'Steam 64',
        'commands' => 'Puedes usar <code>{name}</code> para el nombre de usuario, <code>{steam_id}</code> para el Steam 64 y <code>{steam_id_32}</code> para el Steam 32.',
    ],

    'epic' => [
        'id' => 'ID de Epic Games',
        'commands' => 'Puedes usar <code>{name}</code> para el nombre de usuario del jugador y <code>{game_id}</code> para el ID de Epic Games del jugador.',
    ],

    'xbox' => [
        'missing' => 'Esta cuenta de Microsoft no tiene un perfil Xbox.',
    ],

    'minecraft' => [
        'id' => 'UUID',
        'missing' => 'Esta cuenta de Xbox no tiene un perfil de Minecraft.',
        'child' => 'Esta cuenta es un niño (menores de 18 años) y debe ser añadida a una familia por un adulto para poder iniciar sesión.',
        'commands' => 'Puedes usar <code>{name}</code> para el nombre de usuario del jugador y <code>{uuid}</code> para el UUID del jugador',
    ],

    'minecraft_bedrock' => [
        'id' => 'XUID',
        'commands' => 'Puedes usar <code>{name}</code> para el nombre de usuario del jugador y <code>{xuid}</code> para el XUID del jugador',
    ],
];
