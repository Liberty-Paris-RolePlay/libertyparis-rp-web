<?php

return [
    'title' => 'Segítségnyújtás',

    'categories' => [
        'title' => 'Kategóriák',
        'edit' => '#:category kategória szerkeztése',
        'create' => 'Kategória létrehozása',

        'delete_empty' => 'A kategória jegyeket tartalmaz, és nem törölhető.',
    ],

    'tickets' => [
        'title' => 'Jegyek',
        'show' => '#:ticket Jegy - :name',
        'create' => 'Jegy létrehozása',

        'open' => 'Nyitott Jegyek',
        'assign' => 'Saját maga hozzárendelése',
        'assigned' => 'Hozzárendelve :assignee hoz/hez',
        'clear_assignee' => 'Megbízott kiürítése',

        'all' => 'Hozzárendelt és Nem hozzárendelt',
        'unassigned' => 'Nincs hozzárendelve',
        'self' => 'Hozzám rendelve',
    ],

    'permissions' => [
        'tickets' => 'Segítségnyújtási jegyek megtekintése és kezelése',
        'categories' => 'Segítségnyújtási kategóriák megtekintése és kezelése',
    ],

    'fields' => [
        'title' => 'Ticket sablon területek',
        'info' => 'A jegysablon a szabad szöveges mezők helyett a jegy létrehozásakor megjelenő mezők meghatározására szolgál.',
        'required' => 'Ez a terület kötelező?',
        'options' => 'Beállítások',

        'text' => 'Szöveg',
        'textarea' => 'Textarea (Több sor)',
        'number' => 'Szám',
        'email' => 'Email cím',
        'checkbox' => 'Jelölőnégyzet',
        'dropdown' => 'Legördülő',
    ],

    'settings' => [
        'title' => 'Segítségnyújtási beállítások',
        'home_message' => 'Főoldal üzenet',
        'delay' => 'Ticket közötti késleltetés',
        'webhook' => 'Discord Webhook URL-je',
        'webhook_info' => 'Amikor egy felhasználó jegyet hoz létre vagy megjegyzést ad hozzá, értesítést hoz létre ezen a webhookon. Üresen hagyva letiltja',
        'scheduler' => 'A CRON-feladatok beállítása esetén a jegyek egy bizonyos idő után automatikusan lezárhatók.',
        'auto_close' => 'Az automatikus ticket zárolási delay',
        'auto_close_info' => 'Ha egy jegyre ez idő alatt nem érkezik válasz, az automatikusan lezárásra kerül. A letiltáshoz hagyja üresen.',
        'reopen' => 'Lehetővé teszi a felhasználók számára a lezárt jegyek újbóli megnyitását.',
    ],

    'logs' => [
        'tickets' => [
            'reopened' => '#:id Ticket újranyitva',
            'closed' => '#:id jegy lezárva',
        ],
    ],
];
