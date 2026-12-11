<?php

return [
    'payment' => [
        'subject' => 'Köszönjük a vásárlást',
        'intro' => 'Köszönjük :user a vásárlást! Fizetésedet jóváhagytuk, és néhány percen belül megkapod vásárlásaidat.',
        'total' => 'Összesen: :total',
        'transaction' => 'Tranzakció azonosító: :transaction (:gateway)',
        'date' => 'Dátum: :date',
        'subscription' => 'Ez a fizetéssel a előfizetésed elkezdődőtt :date, tudod módosítani a profilodban.',
        'profile' => 'Ugrás a profilhoz',
    ],

    'giftcard' => [
        'subject' => 'Az ajándék kártyád kódja',
        'intro' => 'Köszönjük a vásárlást! Az ajándék kártyád elérhető.',
        'code' => 'Kód: :code',
        'balance' => 'Egyenleg: :balance',
    ],

    'file' => [
        'subject' => 'Letöltési linked',
        'intro' => 'Köszönjük :user a vásárlást! A vásárláshoz szükséges letöltési link az alábbiakban érhető el.',
    ],
];
