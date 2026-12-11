<?php

return [
    'nav' => [
        'title' => 'Szavazás',
        'settings' => 'Beállítások',
        'sites' => 'Weboldalak',
        'rewards' => 'Jutalmak',
        'votes' => 'Szavazatok',
    ],

    'permission' => 'Szavazás plugin kezelése',

    'settings' => [
        'title' => 'Szavazás oldal beállítások',

        'count' => 'Legjobb játékosok száma',
        'display-rewards' => 'Jutalmak mutatása a szavazás oldalon',
        'ip_compatibility' => 'IPv4/IPv6 kompatibilitás engedélyezése',
        'ip_compatibility_info' => 'Ez a lehetőség lehetővé teszi, hogy javítsa azokat a szavazatokat, amelyeket nem hitelesítettek olyan szavazóhelyeken, amelyek nem fogadják el az IPv6-ot, míg az weboldalod elfogadja, vagy fordítva.',
        'commands' => 'Globális parancsok',
    ],

    'sites' => [
        'title' => 'Weboldalak',
        'edit' => ':site oldal szerkesztése',
        'create' => 'Oldal létrehozása',

        'enable' => 'Oldal engedélyezése',
        'type' => 'Szavazási delay a szavazások között',
        'interval' => 'A szavazások közötti rögzített időköz',
        'daily' => 'Egy megadott idő a napon',
        'delay' => 'Szavazások közötti késleltetés',
        'time' => 'Itt az idő újra szavazni',
        'minutes' => 'perc',

        'list' => 'A szavazatok ellenőrzésére szolgáló oldalak',
        'variable' => 'A <code>{player}</code> használatával használhatod a játékos nevét.',

        'verifications' => [
            'title' => 'Hitelesítés',
            'enable' => 'Szavazások ellenőrzése engedélyezése',

            'disabled' => 'Az ezen a weboldalon leadott szavazatokat nem ellenőrzik.',
            'auto' => 'A szavazatokat ezen az oldalon automatikusan ellenőrzik.',
            'input' => 'Az ezen a weboldalon leadott szavazatok akkor lesznek ellenőrizve, ha az alábbi bejegyzések kitöltésre kerülnek.',

            'pingback' => 'Pingback URL: :url',
            'secret' => 'Titkos (Secret) kulcs',
            'server_id' => 'Szerver azonosító',
            'token' => 'Token',
            'api_key' => 'API kulcs',
        ],
    ],

    'rewards' => [
        'title' => 'Jutalmak',
        'edit' => ':reward jutalom szerkesztése',
        'create' => 'Jutalom létrehozása',

        'require_online' => 'Parancsok végrehajtása, amikor a felhasználó online van a szerveren (csak AzLink esetén elérhető)',
        'enable' => 'Jutalom engedélyezése',
        'single_server' => 'Hagyja, hogy a felhasználó válassza ki a szervert, hogy megkapja a jutalmat',

        'commands' => 'Használhatód <code>{player}</code> hogy használd a játékos nevet, <code>{player}</code> a jutalom neve és <code>{player}</code> a szavazási weboldalnak. A Steam játékok, amit tudsz használni <code>{player}</code> és <code>{player}</code>. a parancsnak nem ezzel kezdődjön <code>/</code>.',
        'monthly' => 'A felhasználók rangsora, akiknek ezt a jutalmat kell adni a hónap végén',
        'monthly_info' => 'Automatikusan adja ezt a jutalmat a hónap végén a felhasználóknak, akik a legjobb szavazók rangsorában a megadott helyeken állnak.',
        'cron' => 'A CRON feladatokat úgy kell beállítania, hogy a hónap végén automatikus jutalmakat használhasson, lásd a <a href="https://azuriom.com/docs/installation" target="_blank" rel="noopener norefferer"> dokumentáción</a> többi információért.',
    ],

    'votes' => [
        'title' => 'Szavazatok',

        'empty' => 'Nincs szavazat a hónapban.',
        'votes' => 'Szavazatok száma',
        'month' => 'Szavazatok száma a hónapban',
        'week' => 'Szavazatok száma a héten',
        'day' => 'Szavazatok száma ma',
    ],

    'logs' => [
        'vote-sites' => [
            'created' => '#:id szavazási oldal létrehozva',
            'updated' => '#:id szavazási oldal frissítve',
            'deleted' => '#:id szavazási oldal törölve',
        ],

        'vote-rewards' => [
            'created' => '#:id szavazási jutalom létrehozva',
            'updated' => '#:id szavazási jutalom frissítve',
            'deleted' => '#:id szavazási jutalom törölve',
        ],

        'settings' => 'Szavazási beállítások frissítve',
    ],
];
