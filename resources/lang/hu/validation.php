<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'A :attribútumot el kell fogadni.',
    'accepted_if' => 'A :attribute akkor kell elfogadni, ha :other :value.
',
    'active_url' => 'A :attribute mezőnek érvényes URL-nek kell lennie.',
    'after' => 'A :attribútumnak a :date után egy dátumnak kell lennie.',
    'after_or_equal' => 'A(z) :attribute a :date után vagy azzal megegyező dátumnak kell lennie.
',
    'alpha' => 'A(z) :attribute csak betűket tartalmazhat.
',
    'alpha_dash' => 'A :attribute csak betűket, számokat, kötőjeleket és aláhúzásokat tartalmazhat.
',
    'alpha_num' => 'A :attribute csak betűket és számokat tartalmazhat.',
    'array' => 'A :attribute tömbnek kell lennie.
',
    'ascii' => 'A :attribute csak egybájtos alfanumerikus karaktereket és szimbólumokat tartalmazhat.',
    'before' => 'A(z) :attribute -nak a :date előtti dátumnak kell lennie.
',
    'before_or_equal' => 'A(z) :attribute a :date előtti vagy azzal megegyező dátumnak kell lennie.
',
    'between' => [
        'array' => 'A(z) :attribute -nak :min és :max elemek között kell lennie.
',
        'file' => 'A(z) :attribute -nak :min és :max kilobájt között kell lennie.',
        'numeric' => 'A(z) :attribute -nak :min és :max között kell lennie.
',
        'string' => 'A :attribute :min és :max karakterek között kell lennie.',
    ],
    'boolean' => 'A :attribute mezőnek igaznak vagy hamisnak kell lennie.',
    'can' => 'A :attribute-es mező nem engedélyezett értéket tartalmaz.',
    'confirmed' => 'A :attribute megerősítése nem egyezik.
',
    'contains' => 'A :attribute mezőnek hiányzik egy kötelező érték.',
    'current_password' => 'A jelszó helytelen.',
    'date' => 'A :attribute-nak érvényes dátumnak kell lennie.',
    'date_equals' => 'A :attribute -nak a :date -nek megfelelő dátumnak kell lennie.
',
    'date_format' => 'A(z) :attribute őssze matchejenek a :format formátumnak.',
    'decimal' => 'A :attribute-nak :decimal tizedesjegynek kell lennie.',
    'declined' => 'A(z)  :attribute el kell utasítani.
',
    'declined_if' => 'A :attribute -ot vissza kell utasítani, ha :other :value.',
    'different' => 'A :attribute és a :other  különbözőnek kell lennie.
',
    'digits' => 'A :attribute :digits számjegyeknek kell lennie.
',
    'digits_between' => 'A(z) :attribute értéke :min és :max közötti számjegy lehet!',
    'dimensions' => 'Az :attribute érvénytelen képmérettel rendelkezik.',
    'distinct' => ':attribute mezőben duplikált érték van.',
    'doesnt_end_with' => 'A :attribute nem végződhet a következők egyikével: :values.',
    'doesnt_start_with' => 'Az :attribute a következők valamelyikével kell kezdődnie: :values.
',
    'email' => 'A :attribute egy érvényes e-mail címnek kell lennie.
',
    'ends_with' => 'Az :attribute -nak a következők valamelyikével kell végződnie: :values.
',
    'enum' => 'A kiválasztott :attribute érvénytelen.
',
    'exists' => 'A kiválasztott :attribute érvénytelen.',
    'extensions' => 'A :attribute-es mezőnek a következő kiterjesztések valamelyikével kell rendelkeznie: :values.',
    'file' => 'A :attribute fájlnak kell lennie.',
    'filled' => 'A :attribute mezőnek értékkel kell rendelkeznie.
',
    'gt' => [
        'array' => 'A :attribute több mint :value elemet kell tartalmaznia.
',
        'file' => 'A(z) :attribute mérete nagyobb kell, hogy legyen, mint :value kilobájt.',
        'numeric' => 'A(z) :attribute nagyobb kell, hogy legyen, mint :value.',
        'string' => ':attribute nagyobb kell legyen mint :value karakter.',
    ],
    'gte' => [
        'array' => 'A :attribute nek- legalább :value elemekkel kell rendelkeznie.',
        'file' => 'A(z) :attribute mérete nem lehet kevesebb, mint :value kilobájt.',
        'numeric' => 'A :attribute nagyobbnak, vagy egyenlőnek kell lennie, mint a :value.',
        'string' => 'A :attribute nagyobbnak, vagy egyenlőnek kell lennie, mint a :value karakter.',
    ],
    'hex_color' => 'A :attribute-es mezőnek érvényes hexadecimális színnek kell lennie.',
    'image' => 'A :attribute fényképnek kell lennie.',
    'in' => 'A kiválasztott :attribute érvénytelen.
',
    'in_array' => 'A :attribute mezőnek léteznie kell a :other-ban.',
    'integer' => 'A :attribute -nak egész számnak kell lennie.
',
    'ip' => 'A(z) :attribute érvényes IP cím kell, hogy legyen!',
    'ipv4' => 'A(z) :attribute érvényes IPv4 cím kell, hogy legyen!',
    'ipv6' => 'A(z) :attribute érvényes IPv6 cím kell, hogy legyen!',
    'json' => ':attribute érvényes JSON karakterlánc kell legyen.',
    'list' => 'A :attribute mezőnek benne kell lennie a listában.',
    'lowercase' => 'A :attribute-nak kisbetűnek kell lennie.',
    'lt' => [
        'array' => 'A :attribute kevesebbnek kell lennie, mint :value adat.',
        'file' => 'A :attribute kisebbnek kell lennie, mint a :value kilobájt.
',
        'numeric' => 'A :attribute kevesebbnek kell lennie, mint :value.',
        'string' => 'A :attribute -nak kevesebbnek kell lennie, mint a :value karaktereknek.
',
    ],
    'lte' => [
        'array' => 'A(z) :attribute legfeljebb :value elemet kell, hogy tartalmazzon.',
        'file' => 'A(z) :attribute mérete nem lehet több, mint :value kilobájt.',
        'numeric' => 'A :attribute kevesebbnek, vagy egyenlőnek kell lennie, mint :value.',
        'string' => 'A :attribute kevesebbnek, vagy egyenlőnek kell lennie, mint :value karakter.',
    ],
    'mac_address' => 'Az  :attribute -nak érvényes MAC-címnek kell lennie.
',
    'max' => [
        'array' => 'A :attribute nem tartalmazhat tobb adatot, mint :max.',
        'file' => ':attribute nem lehet nagyobb mint :max kilobájt.',
        'numeric' => 'A(z) :attribute értéke nem lehet nagyobb, mint :max!',
        'string' => 'A :attribute nem lehet nagyobb, mint :max karakter.',
    ],
    'max_digits' => 'A :attribute nem lehet több :max számjegynél.',
    'mimes' => 'A(z) :attribute kizárólag az alábbi fájlformátumok egyike lehet: :values.',
    'mimetypes' => 'A :attribute ilyen fájl típusnak kell lennie: :values.',
    'min' => [
        'array' => ':attribute legalább :min elem kell legyen.',
        'file' => 'A :attribute legalább :min kilobájtnak kell lennie.',
        'numeric' => 'A :attribute legalább :min kell lennie.',
        'string' => 'A(z) :attribute legalább :min karakteresnek kell lennie.
',
    ],
    'min_digits' => 'A :attribute-nak legalább :min számjegyből kell állnia.',
    'missing' => 'A :attribute-as mezőnek hiányoznia kell.',
    'missing_if' => 'A :attribute-as mezőnek hiányoznia kell, ha a :other az :value.',
    'missing_unless' => 'A :attribute-as mezőnek hiányoznia kell, hacsak a :other nem :value.',
    'missing_with' => 'A :attribute-as mezőnek hiányoznia kell, ha a :values szerepel.',
    'missing_with_all' => 'A :attribute mezőnek hiányoznia kell, ha :values van jelen.',
    'multiple_of' => 'A :attribute a :value többszörösének kell lennie.
',
    'not_in' => 'A kiválasztott :attribute érvénytelen.
',
    'not_regex' => 'A(z) :attribute formátum érvénytelen.
',
    'numeric' => ':attribute szám kell legyen.',
    'password' => [
        'letters' => 'A(z) :attribute -nak legalább egy szimbólumot kell tartalmaznia.
',
        'mixed' => 'A :attribute legalább egy nagy- és egy kisbetűt kell tartalmaznia.
',
        'numbers' => 'A :attribute legalább egy számot kell tartalmaznia.
',
        'symbols' => 'A(z) :attribute -nak legalább egy szimbólumot kell tartalmaznia.
',
        'uncompromised' => 'Az adott :attribute megjelent egy adatszivárgásban. Kérjük, válasszon másik :attribute.
',
    ],
    'present' => 'A(z) :attribute mezőnek jelen kell lennie.
',
    'present_if' => 'A :attribute-es mezőnek jelen kell lennie, ha a :other az :value.',
    'present_unless' => 'A :attribute-es mezőnek jelen kell lennie, kivéve, ha a :other az :value.',
    'present_with' => 'A :attribute-es mezőnek jelen kell lennie, ha :values van jelen.',
    'present_with_all' => 'A :attribute mezőnek jelen kell lennie, ha :values van jelen.',
    'prohibited' => 'A(z) :attribute mező tiltott.
',
    'prohibited_if' => 'A(7) :attribute mező tilos, ha :other :value.',
    'prohibited_unless' => 'A(z) :attribute mező tilos, hacsak a :other nem szerepel a :values mezőben.
',
    'prohibits' => 'A(z) :attribute mező tiltja a :other jelenlétét.
',
    'regex' => 'A(z) :attribute formátum érvénytelen.
',
    'required' => 'A(z) :attribute mező kitöltése kötelező.
',
    'required_array_keys' => 'Az :attribute mezőnek a következőket kell tartalmaznia: :values.
',
    'required_if' => 'A :attribute mező akkor kötelező, ha :other :value.',
    'required_if_accepted' => 'A :attribute-as mező kitöltése kötelező, ha elfogadja a :other-at.',
    'required_if_declined' => 'A :attribute-as mező kitöltése kötelező, ha elutasítja a :other-at.',
    'required_unless' => 'A :attribute mező kötelező, hacsak a :other nem szerepel a :values mezőben.
',
    'required_with' => 'A :attribute mező akkor kötelező, ha a :values jelen van.
',
    'required_with_all' => 'A :attribute mező akkor kötelező, ha :values jelen van.',
    'required_without' => 'A :attribute mező akkor kötelező, ha a :values nincs jelen.',
    'required_without_all' => 'A :attribute mező akkor kötelező, ha a :values egyike sincs jelen.
',
    'same' => 'A :attribute mezőnek értékkel kell rendelkeznie :other.',
    'size' => [
        'array' => 'A :attribute :size elemeket kell tartalmaznia.
',
        'file' => 'A :attribute :size kilobájtnak kell lennie.
',
        'numeric' => 'Az :attribute -nak :size-nak kell lennie.
',
        'string' => 'A :attribute :size karaktereknek kell lennie.
',
    ],
    'starts_with' => 'Az :attribute a következők valamelyikével kell kezdődnie: :values.
',
    'string' => 'A :attribute egy karakterláncnak kell lennie.
',
    'timezone' => 'Az :attribute érvényes időzónának kell lennie.
',
    'unique' => 'A :attribute már foglalt.',
    'uploaded' => 'Az :attribute feltöltése sikertelen volt. Talán ez túl nehéz.
',
    'uppercase' => 'A :attribute-nak nagybetűnek kell lennie.',
    'url' => 'A :attribute érvényes URL-nek kell lennie.',
    'ulid' => 'A :attribute-nak érvényes ULID-nek kell lennie.',
    'uuid' => 'A :attribute érvényes UUID-nek kell lennie.',

    'username' => 'A :attribute érvényes felhasználónévnek kell lennie.',
    'slug' => 'A :attribute csak kisbetűket, számokat és kötőjeleket tartalmazó slugnak kell lennie.',
    'game_auth' => 'A :attribute érvényes :game felhasználónévnek kell lennie.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'egyéni-üzenet',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'address' => 'cím',
        'category_id' => 'kategória',
        'code' => 'kód',
        'color' => 'szín',
        'commands' => 'parancsok',
        'conditions' => 'feltételek',
        'content' => 'tartalom',
        'description' => 'leírás',
        'email' => 'e-mail cím',
        'expires_at' => 'lejárat ideje',
        'icon' => 'ikon',
        'image' => 'kép',
        'join_url' => 'csatlakozási URL',
        'link' => 'link',
        'money' => 'pénz',
        'name' => 'név',
        'page' => 'oldal',
        'password' => 'jelszó',
        'plugin' => 'plugin',
        'port' => 'port',
        'post' => 'link',
        'price' => 'ár',
        'published_at' => 'közzétéve',
        'quantity' => 'mennyiség',
        'reason' => 'indok',
        'role_id' => 'rang',
        'server' => 'szerver',
        'short_description' => 'rövid leírás',
        'slug' => 'slug',
        'start_date' => 'kezdő dátum',
        'title' => 'cím',
        'type' => 'típus',
        'url' => 'url',
        'user' => 'felhasználó',
        'user_id' => 'felhasználói azonosító',
        'value' => 'érték',
    ],

];
