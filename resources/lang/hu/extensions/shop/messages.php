<?php

return [
    'title' => 'Bolt',
    'welcome' => 'Üdvözlünk a boltban!',

    'buy' => 'Vásárlás',

    'free' => 'Ingyenes',

    'periods' => [
        'hours' => 'órák',
        'days' => 'napok',
        'weeks' => 'hetek',
        'months' => 'hónapok',
        'years' => 'évek',
    ],

    'fields' => [
        'balance' => 'Egyenleg',
        'category' => 'Kategória',
        'code' => 'Kód',
        'commands' => 'Parancsok',
        'currency' => 'Pénznem',
        'discount' => 'Kedvezmény',
        'expire_date' => 'Lejárati dátum',
        'gateways' => 'Fizetési módok',
        'global_limit' => 'Globális vásárlési limit',
        'original_balance' => 'Eredeti Egyenleg',
        'package' => 'Csomag',
        'packages' => 'Csomagok',
        'payment_id' => 'Fizetési azonosító',
        'payments' => 'Fizetések',
        'price' => 'Ár',
        'quantity' => 'Mennyiség',
        'renewal_date' => 'Megújítás dátuma',
        'required' => 'Kötelező',
        'required_packages' => 'Szükséges csomagok',
        'required_roles' => 'Szükséges rang',
        'role' => 'A vásárlás után beállítandó rang',
        'start_date' => 'Kezdő dátum',
        'subscription' => 'Előfizetés',
        'subscription_id' => 'Előfizetés ID',
        'total' => 'Összesen',
        'user_id' => 'Felhasználói azonosító',
        'user_limit' => 'Felhasználói vásárlási limit',
    ],

    'actions' => [
        'subscribe' => 'Előfizetés',
        'manage' => 'Előfizetés kezelése',
        'move' => 'Áthelyezés',
    ],

    'goal' => [
        'title' => 'Havi cél',
        'progress' => ':count% kész',
    ],

    'recent' => [
        'title' => 'Legutóbbi kifizetések',
        'empty' => 'Nincsenek friss kifizetések
',
    ],

    'top' => [
        'title' => 'Legjobb vásárló
',
    ],

    'cart' => [
        'title' => 'Kosár',
        'success' => 'Vásárlása sikeresen befejeződött.',
        'guest' => 'Be kell jelentkeznek, hogy vásárolhass.',
        'empty' => 'Üres a kosarad.',
        'checkout' => 'Fizetés',
        'clear' => 'Kosár kiürítése',
        'pay' => 'Fizetés',
        'back' => 'Vissza a bolthoz',
        'total' => 'Összesen: :total',
        'payable_total' => 'Teljes összeg fizetése :total',
        'credit' => 'Kredit',
        'added' => 'A csomag hozzáadva lett a kosárhoz. <a href=":cart">A fizetéshez tekintse meg a kosarat</a>.',

        'confirm' => [
            'title' => 'Fizetés?',
            'price' => 'Biztos vagy benne, hogy meg akarod venni ezt a kosarat :price-ért?',
        ],

        'errors' => [
            'money' => 'Nincs elég pénzed a vásárláshoz.',
            'execute' => 'Váratlan hiba történt a fizetés során, a vásárlásodat visszatérítettük.',
        ],
    ],

    'coupons' => [
        'title' => 'Kuponok',
        'add' => 'Kupon hozzáadása',
        'error' => 'Ez a kupon nem létezik, lejárt vagy már nem használható fel.',
        'cumulate' => 'Ez a kupon nem használható fel más kuponnal együtt.',
    ],

    'payment' => [
        'title' => 'Fizetés',
        'manual' => 'Manuális fizetés',

        'empty' => 'Nincs elérhető fizetési mód.',

        'info' => 'Vásárlás #:id a :website oldalon',
        'subscription' => ':package - Előfizetés (Felhasználó #:user)',
        'error' => 'A kifizetést nem lehetett teljesíteni.',
        'giftcards' => 'Ajándék kártyák',

        'success' => 'A fizetés befejeződött, és kevesebb mint egy percen belül megkapod a vásárlásodat a játékban.',
        'pending' => 'Fizetés folyamatban, a fizetés megerősítése után megkapod a vásárlásodat a játékban.',

        'price' => 'Ár: :price',
        'variables' => 'Változók:',

        'webhook' => 'Bolti Fizetés #:id',
        'webhook_chargeback' => 'Bolti Fizetés #:id - Visszatérítés',
        'webhook_refund' => 'Bolti Fizetés #:id - Visszatérítésre került',
    ],

    'categories' => [
        'empty' => 'Ez a kategória üres.',
    ],

    'packages' => [
        'limit' => 'A lehető legtöbbet vásároltad meg ehhez a csomaghoz.',
        'requirements' => 'A csomag megvásárlásához nincsenek meg a szükséges feltételek.',
        'cumulate' => 'Ezt a csomagot nem vásárolhatja meg egy másik, ugyanabból a kategóriából származó csomaggal együtt ugyanabban a vásárlásban.',
        'file' => 'Kattints hogy letölsd a fájlt :file',
    ],

    'offers' => [
        'gateway' => 'Fizetés típusa',
        'amount' => 'Összeg',

        'empty' => 'Jelenleg nem állnak rendelkezésre ajánlatok.',
    ],

    'profile' => [
        'payments' => 'Kifizetéseid',
        'subscriptions' => 'Előfizetéseid',
        'money' => 'Egyenleged: :balance',
    ],

    'giftcards' => [
        'title' => 'Ajándék kártyák',
        'error' => 'Ez az ajándékkártya nem létezik, lejárt vagy már nem használható fel.',
        'add' => 'Ajándékkártya hozzáadása',
        'notification' => 'Megkaptad a ajándék kártyát, a kód :code (:balance).',
        'pending' => 'A fizetés már megkezdődött erre az ajándékkártyára. Fejezze be a fizetést, vagy várjon néhány percet.',
    ],
];
