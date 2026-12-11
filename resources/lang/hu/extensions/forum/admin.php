<?php

return [

    'nav' => [
        'settings' => 'Beállítások',
        'forums' => 'Fórumok',
        'tags' => 'Címkék',
    ],

    'settings' => [
        'title' => 'Fórum beállítások',
        'home_message' => 'Főoldal üzenet',
        'webhook' => 'Discord Webhook URL-je',
        'webhook_info' => 'Egy értesítés lesz kiküldve amikor egy új üzenet érkezik. Hagyd üresen a letiltásához',
    ],

    'categories' => [
        'title' => 'Kategóriák',
        'edit' => 'Kategória szerkesztése :kategória',
        'create' => 'Kategória létrehozása',

        'delete_error' => 'Ez a kategória fórumokat tartalmaz és nem törölhető.',
    ],

    'forums' => [
        'title' => 'Fórumok',
        'create' => 'Fórum létrehozása',
        'edit' => 'Fórum módosítása :forum',

        'create_category' => 'Kategória létrehozása',
        'create_forum' => 'Fórum létrehozása',

        'parent' => 'Szülői fórum',
        'restricted' => 'A fórumhoz való hozzáférés korlátozása csak bizonyos szerepkörök számára
',
        'default_tags' => 'Alapértelmezett címék',
        'lock' => 'Fórum zárolása',
        'lock_info' => 'Azok a felhasználók, akik nem adminok, nem tudnak beszélgetéseket létrehozni.',
        'private' => 'Privát fórum',
        'private_info' => 'Felhasználók akik csak a saját beszélgetést és a kitűzőttet.',

        'updated' => 'Az fórúm sorrendje frissítve.',
        'delete_error' => 'Az alfórumokat tartalmazó fórumokat nem lehet törölni.',
    ],

    'discussions' => [
        'card' => 'Fórumbeszélgetések
',
    ],

    'posts' => [
        'card' => 'Fórum megbeszélések',

        'recent' => 'Legutóbbi posztok a kezdőlapon',
        'delay' => 'Késleltetés a hozzászólások között',
        'seconds' => 'másodperc',
    ],

    'tags' => [
        'title' => 'Címkék',
        'create' => 'Címke létrehozása',
    ],

    'logs' => [
        'forum-discussions' => [
            'deleted' => 'Törölt vita #:id
',
            'pinned' => 'Kitűzött vita #:id',
            'unpinned' => 'Függetlenített vita #:id',
            'locked' => 'Lezárult vita #:id',
            'unlocked' => 'Feloldott vita #:id',
        ],

        'forum-posts' => [
            'deleted' => '#:id bejegyzés törölve',
        ],

        'forum-categories' => [
            'created' => 'Létrehozott fórum kategória #:id
',
            'updated' => 'Frissített fórum kategória #:id
',
            'deleted' => 'Törölt fórum kategória #:id',
        ],

        'forum-forums' => [
            'created' => 'Létrehozott fórum #:id',
            'updated' => 'Frissített fórum #:id
',
            'deleted' => 'Törölt fórum #:id',
        ],
    ],

    'permissions' => [
        'forums' => 'Fórumok és kategóriák kezelése
',
        'discussions' => 'Fórumbeszélgetések kezelése (áthelyezés, szerkesztés, törlés, kitűzés, zárolás)
',
        'private' => 'Más felhasználók vitáinak megtekintése privát fórumokon',
        'delete_own_posts' => 'Saját megbeszélések törlése',
        'locked' => 'Vita létrehozzása a zárolt fórúmban'
    ],
];
