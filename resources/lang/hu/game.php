<?php

return [
    'fivem' => [
        'id' => 'Cfx.re azonosító',
        'name' => 'Cfx.re felhasználónév',
        'commands' => 'Használhatód <code>{name}</code> a felhasználónévnek, <code>{id}</code> az azonoítónak, <code>{fivem_id}</code> a Cfx.re azonoítónak, <code>{steam_id}</code> a Steam azonoítónak<code>{steam_hex}</code> a Steam hex azonosítónak',
    ],

    'steam' => [
        'id' => 'Steam Azonoító 64',
        'commands' => 'Használd a <code>{name}</code> -et a felhasználónév, a <code>{steam_id}</code> -t a SteamID és a <code>{steam_id_32}</code> a SteamID 32 behelyettesítésére.',
    ],

    'epic' => [
        'id' => 'Epic Games Azonosító',
        'commands' => 'Használhatód <code>{name}</code> a felhasználónévnek és <code>{game_id}</code> a Epic Games Azonoítónak.',
    ],

    'xbox' => [
        'missing' => 'Ez a Microsoft-fiók nem rendelkezik Xbox-profillal.',
    ],

    'minecraft' => [
        'id' => 'UUID',
        'missing' => 'Ennek az Xbox-fióknak nincs Minecraft-profilja.',
        'child' => 'Ez a fiók gyermek fiók (18 alatti) és hozzá legyen adva egy családhoz egy felnőtt által és őregebb legyen hogy tudjon vársárolni.',
        'commands' => 'Használd a <code>{name}</code> -et a játékos felhasználóneve és a <code>{uuid}</code> -t a játékos UUID-ja helyettesítésére',
    ],

    'minecraft_bedrock' => [
        'id' => 'XUID',
        'commands' => 'Használd a <code>{name}</code> -et a játékos felhasználóneve és a <code>{xuid}</code> -t a játékos XUID-ja helyettesítéséhez',
    ],
];
