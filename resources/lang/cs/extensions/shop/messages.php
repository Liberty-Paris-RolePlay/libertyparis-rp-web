<?php

return [
    'title' => 'Obchod',
    'welcome' => 'Vítejte v obchodě!',

    'buy' => 'Zakoupit',

    'free' => 'Zdarma',

    'periods' => [
        'hours' => 'hodiny',
        'days' => 'dny',
        'weeks' => 'týdny',
        'months' => 'měsíce',
        'years' => 'roky',
    ],

    'fields' => [
        'balance' => 'Zůstatek',
        'category' => 'Kategorie',
        'code' => 'Kód',
        'commands' => 'Příkazy',
        'currency' => 'Měna',
        'discount' => 'Sleva',
        'expire_date' => 'Platnost do',
        'gateways' => 'Brány',
        'global_limit' => 'Globální limit nákupu',
        'original_balance' => 'Původní zůstatek',
        'package' => 'Balíček',
        'packages' => 'Balíčky',
        'payment_id' => 'ID platby',
        'payments' => 'Platby',
        'price' => 'Cena',
        'quantity' => 'Množství',
        'renewal_date' => 'Datum obnovení',
        'required' => 'Vyžadováno',
        'required_packages' => 'Vyžadované balíčky',
        'required_roles' => 'Požadovaná role',
        'role' => 'Role k nastavení po nákupu',
        'start_date' => 'Platnost od',
        'subscription' => 'Předplatné',
        'subscription_id' => 'ID předplatného',
        'total' => 'Celkem',
        'user_id' => 'ID uživatele',
        'user_limit' => 'Limit nákupů uživatele',
    ],

    'actions' => [
        'subscribe' => 'Zakoupit',
        'manage' => 'Spravovat předplatné',
        'move' => 'Přesunout',
    ],

    'goal' => [
        'title' => 'Cíl měsíce',
        'progress' => ':count% dokončeno',
    ],

    'recent' => [
        'title' => 'Nedávné platby',
        'empty' => 'Žádné nedávné platby',
    ],

    'top' => [
        'title' => 'Nejlepší zákazník',
    ],

    'cart' => [
        'title' => 'Košík',
        'success' => 'Vaše platba byla úspěšně dokončena.',
        'guest' => 'Pro nákup musíte být přihlášeni.',
        'empty' => 'Váš košík je prázdný.',
        'checkout' => 'Platba',
        'clear' => 'Vymazat košík',
        'pay' => 'Zaplatit',
        'back' => 'Zpět do obchodu',
        'total' => 'Celkem: :total',
        'payable_total' => 'Celkem k platbě: :total',
        'credit' => 'Připsat',
        'added' => 'The package has been added to your cart. <a href=":cart">View cart to proceed to payment</a>.',

        'confirm' => [
            'title' => 'Zaplatit?',
            'price' => 'Opravdu si chcete koupit obsah tohoto košíku za :price?',
        ],

        'errors' => [
            'money' => 'Nemáte dostatek peněz pro tento nákup.',
            'execute' => 'Při platbě došlo k neočekávané chybě, váš nákup byl vrácen.',
        ],
    ],

    'coupons' => [
        'title' => 'Kupóny',
        'add' => 'Přidat kupón',
        'error' => 'Tento kupón neexistuje, vypršel nebo již nemůže být použit.',
        'cumulate' => 'Tento kupón nelze použít s dalším kupónem.',
    ],

    'payment' => [
        'title' => 'Platba',
        'manual' => 'Manuální platba',

        'empty' => 'V současné době nejsou dostupné žádné platební metody.',

        'info' => 'Nákup #:id na :website',
        'subscription' => ':package - předplatné (uživatel #:user)',
        'error' => 'Platba nemohla být dokončena.',
        'giftcards' => 'Dárkové karty',

        'success' => 'Platba byla dokončena, nákup byste měli obdržet ve hře do minuty.',
        'pending' => 'Nevyřízená platba. Svůj nákup obdržíte ve hře, jakmile bude platba potvrzena.',

        'price' => 'Price: :price',
        'variables' => 'Variables:',

        'webhook' => 'Shop Payment #:id',
        'webhook_chargeback' => 'Shop Payment #:id - Chargeback',
        'webhook_refund' => 'Shop Payment #:id - Refunded',
    ],

    'categories' => [
        'empty' => 'Tato kategorie je prázdná.',
    ],

    'packages' => [
        'limit' => 'Zakoupili jste si maximální možné množství těchto balíčků.',
        'requirements' => 'Nesplňujete požadavky k zakoupení tohoto balíčku.',
        'cumulate' => 'Tento balíček si nemůžete zakoupit s jiným ze stejné kategorie ve stejném nákupu.',
        'file' => 'Klikněte sem pro stažení souboru :file',
    ],

    'offers' => [
        'gateway' => 'Typ platby',
        'amount' => 'Částka',

        'empty' => 'Momentálně nejsou dostupné žádné nabídky.',
    ],

    'profile' => [
        'payments' => 'Vaše platby',
        'subscriptions' => 'Vaše předplatná',
        'money' => 'Peníze: :balance',
    ],

    'giftcards' => [
        'title' => 'Dárkové karty',
        'error' => 'Tato dárková karta neexistuje, vypršela nebo již nemůže být použita.',
        'add' => 'Přidat dárkovou kartu',
        'notification' => 'Obdrželi jste dárkovou kartu, její kód je :code (:balance).',
        'pending' => 'Platba pro tuto dárkovou kartu již byla zahájena. Dokončete platbu nebo počkejte několik minut.',
    ],
];
