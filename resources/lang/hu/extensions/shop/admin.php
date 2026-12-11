<?php

return [
    'nav' => [
        'title' => 'Bolt',
        'settings' => 'Beállítások',
        'packages' => 'Csomagok',
        'gateways' => 'Fizetési módok',
        'offers' => 'Ajánlatok',
        'coupons' => 'Kuponok',
        'giftcards' => 'Ajándékkártyák',
        'discounts' => 'Kedvezmények',
        'payments' => 'Fizetések',
        'subscriptions' => 'Előfizetések',
        'variables' => 'Változók',
        'purchases' => 'Vásárlások',
        'statistics' => 'Statisztikák',
    ],

    'permissions' => [
        'settings' => 'Bolt beállítások kezelése',
        'packages' => 'Bolt csomagok és kategóriák kezelése',
        'gateways' => 'Bolt fizetési átjárók kezelése',
        'promotions' => 'Bolt kuponjai és elárazások kezelése',
        'giftcards' => 'Ajándék kártyák ketzelése',
        'payments' => 'Üzleti fizetések/vásárlások és előfizetések létrehozása és megtekintése',
    ],

    'categories' => [
        'title' => 'Kategóriák',
        'edit' => ':category kategória szerkesztése',
        'create' => 'Kategória létrehozása',

        'parent' => 'Szülőkategória',
        'delete_error' => 'Azok a kategóriák amelyekben csomagok vannak nem törölhetőek.',

        'cumulate' => 'Összesített vásárlások ebben a kategóriában',
        'cumulate_info' => 'Azok a felhasználók, akik már vásároltak egy csomagot ebben a kategóriában, kedvezményt kapnak, és csak a különbözetet kell megfizetniük, ha drágább csomagot vásárolnak.
',
        'cumulate_strict' => 'Megakadályozza, hogy a felhasználók olcsóbb csomagot vásároljanak, mint az ebben a kategóriában már megvásárolt csomagok',
        'single_purchase' => 'Korlátozza a felhasználót egyetlen csomag megvásárlására ebből a kategóriából',
        'enable' => 'Kategória engedélyezése',
    ],

    'offers' => [
        'title' => 'Ajánlatok',
        'edit' => ':offer ajánlat szerkesztése',
        'create' => 'Ajánlat létrehozása',

        'enable' => 'Ajánlat engedélyezése',
    ],

    'coupons' => [
        'title' => 'Kuponok',
        'edit' => ':coupon kupon szerkesztése',
        'create' => 'Kupon létrehozás',

        'global' => 'A kupon legyen aktív az összes boltban ?',
        'cumulate' => 'Engedélyezi, hogy ezt a kupont más kuponokkal együtt használja fel',
        'user_limit' => 'Felhasználói korlát',
        'global_limit' => 'Globális korlát',
        'active' => 'Aktív',
        'usage' => 'Alatti használató limit',
        'enable' => 'Kupon engedélyezése',
    ],

    'giftcards' => [
        'title' => 'Ajándékkártyák',
        'edit' => ':giftcard ajándékkártya szerkesztése',
        'create' => 'Ajándékkártya létrehozása',

        'global_limit' => 'Globális korlát',
        'active' => 'Aktív',
        'enable' => 'Ajándékkártya engedélyezése',
        'pending' => 'Fizetés folyamatban van, az egyenleg lehet, hogy még nem frissült.',
    ],

    'discounts' => [
        'title' => 'Kedvezmények',
        'edit' => ':discount kedvezmény szerkesztése',
        'create' => 'Kedvezmény létrehozása',

        'global' => 'A kedvezménynek az összes boltban aktívnak kell lennie?',
        'active' => 'Aktív',
        'enable' => 'Kedvezmény engedélyezése',
        'restricted' => 'A kedvezményt csak bizonyos szerepkörökre korlátozhatja',
    ],

    'packages' => [
        'title' => 'Csomagok',
        'edit' => ':package csomag szerkesztése',
        'create' => 'Csomag létrehozása',

        'every' => 'minden',
        'after' => 'után',

        'updated' => 'Csomagok frissítve lettek.',

        'variables' => 'Egyéni változók',
        'files' => 'Letölthető fájlok',
        'role' => 'A csomag lejáratakor beállítandó szerep',
        'money' => 'A felhasználónak adandó pénz a vásárlás után',
        'has_giftcard' => 'Ajándékkártya létrehozása a vásárlás után és átadása a felhasználónak',
        'giftcard_balance' => 'Ajándék kártya egyenlege',
        'giftcard_fixed' => 'Fix összeg',
        'giftcard_dynamic' => 'Csomag árra',
        'command' => 'A parancs nem kezdődhet a <code>/</code> karakterrel. A játékosnév használatához használd a <code>{player}</code>. Steam játékokhoz használd a <code>{steam_id}</code> és a <code>{steam_id_32}</code> kódot is. A többi placeholder itt található: :placeholders.',
        'has_user_limit' => 'Adjon hozzá egy egyéni vásárlási limitet felhasználónként erre a csomagra vonatkozóan',
        'has_global_limit' => 'Globális vásárlási limit hozzáadása ehhez a csomaghoz',
        'limit_period' => 'Határidő',
        'limits_no_expired' => 'A lejárt csomagok kizárása a vásárlási limitek kiszámításakor',
        'no_period' => 'Nincs időszak',
        'custom_price' => 'Lehetővé teszi a felhasználó számára, hogy kiválassza a fizetendő árat (a csomag ára lesz a minimum)',
        'enable_quantity' => 'Engedélyezd a mennyiséget',

        'billing' => 'Számlázás típusa',
        'billing_period' => 'Számlázási időszak',
        'one_off' => 'Egyszeri kifizetés',
        'subscription' => 'Előfizetés automatikus megújítás',
        'subscription_info' => 'Győződjön meg róla, hogy a fizetési átjáró támogatja az előfizetéseket. Amikor egy előfizetés létrejön, a felhasználónak ugyanazt az árat kell fizetnie, amíg az előfizetést le nem mondja (az első fizetés során aktív kedvezményt a következő fizetéseknél is alkalmazni kell).',
        'expiring' => 'Egyszeri fizetés és lejárttal',
        'expiring_info' => 'Ez a termék automatikusan el lesz távolítva egy megadott időszakban.',
        'scheduler' => 'CRON feladatok nincsenek engedélyezve, fel kell állítanod előfizetésekből és lejáratos csomagokkal, látogasd meg <a href="https://azuriom.com/docs/installation" target="_blank" rel="noopener norefferer">dokumentációt</a> több információ ért.',

        'create_category' => 'Kategória létrehozása',
        'create_package' => 'Csomag létrehozása',

        'enable' => 'Csomag engedélyezése',
        'ignore_quantity' => 'Vásárlásonként csak egyszer hajtja végre a parancsot, függetlenül a mennyiségtől (kötelező <code>{quantity}</code> változó a parancsban).',
    ],

    'commands' => [
        'online' => 'Várakozz a játékos online létére aztán hajtsd végre a parancsot (AzLink kell hozzá)',
        'offline' => 'Végre hajtasa a parancsot egyből, a játékos státusza(online/offline) nem számit',
        'servers' => 'Egy szervert hozzá kell adnod hogy létrehozd a parancsot.',

        'trigger' => 'Parancs ravasz',
        'command' => 'Parancs',
        'condition' => 'Végre hajtott parancs állapota',

        'triggers' => [
            'purchase' => 'Kezdeti vásárlás',
            'expiration' => 'Lejárat után',
            'refund' => 'Fizetés visszatérítve',
            'chargeback' => 'Visszatérítés',
            'renewal' => 'Feliratkozás megújítása',
        ],
    ],

    'gateways' => [
        'title' => 'Fizetési módok',
        'edit' => ':gateway fizetési mód szerkesztése',
        'create' => 'Fizetési mód hozzáadása',

        'current' => 'Jelenlegi fizetési mód',
        'add' => 'Új fizetési mód hozzáadása',
        'info' => 'Ha a Cloudflare vagy tűzfal használata esetén problémái vannak a fizetésekkel, próbálja meg követni a <a href="https://azuriom.com/docs/faq" target="_blank" rel="noopener norefferer">FAQ</a>-ban található lépéseket.',

        'country' => 'Ország',
        'sandbox' => 'Sandbox',
        'api-key' => 'API kulcs',
        'token' => 'Hozzáférésí token',
        'public-key' => 'Nyilvános (Public) kulcs',
        'private-key' => 'Privát (Private) kulcs',
        'secret-key' => 'Titkos (Secret) kulcs',
        'endpoint-secret' => 'Titok aláírása',
        'service-id' => 'Szolgáltatás azonosító',
        'client-id' => 'Ügyfél azonosító',
        'merchant-id' => 'Kereskedő azonosító',
        'project-id' => 'Projekt azonosító',
        'webhook_id' => 'Webhook azonosító',
        'website_id' => 'Weboldal azonosító',
        'env' => 'Környezet',

        'subscription' => 'Ez a fizetési átjáró támogatja az automatikus előfizetés-megújítást.',
        'no_subscription' => 'Ez a fizetési átjáró nem támogat automatikus előfizetés megújítást.',

        'paypal_email' => 'PayPal e-mail cím',
        'paypal_info' => 'Kérlek nézd meg hogy amit megadtál <strong>Elsődleges</strong> email cím ami egy PayPal fiók-e.',
        'paypal_checkout' => 'A PayPal műszerfalon, az API-alkalmazásban hozzon létre egy webhookot a következő URL-címmel<code>:url</code> és válaszd ki a eventeket <code>:events</code>.',
        'stripe_info' => 'A Stripe kezelőfelületen be kell állítanod a webhook URL-címét a következőre: <code>:url</code>, és ki kell választanod a <code>:events</code> eseményt.',
        'paymentwall_info' => 'A PaymentWall kezelőfelületen a pingback URL címét a <code>:url</code> értékre kell beállítanod.',
        'xsolla' => 'Az Xsolla kezelőfelületen be kell állítanod a webhook URL-t <code>:url</code>-re, engedélyezni kell a "Tranzakció külső azonosítóját" a "Fizetőállomás" beállításoknál, tesztelni kell a webhookokat, majd engedélyezni kell a "Pénztár" opciót a "Fizetőállomás" beállításoknál.',
        'skrill_email' => 'Skrill email cím',
        'skrill_secret' => 'Titkos szó',
        'skrill_info' => 'A weboldaé azonosító a titkos szó(angolul) megtalálható a Skrill kezelőfelületen ezzel a névvel "Developer Settings".',
        'mercadopago' => 'A Mercado Pago megbízólevélnek a következőkre kell vonatkoznia <strong>Pénztár Pro</strong> integrációval.',

        'stripe_invoice' => 'Engedélyezze az automatikus számlázást a Stripe-on',

        'enable' => 'Fizetési mód engedélyezése',
    ],

    'payments' => [
        'title' => 'Fizetések',
        'show' => '#:payment fizetés',

        'info' => 'Fizetési információ',
        'items' => 'Vásárolt tárgyak',

        'card' => 'Bolti fizetések',

        'status' => [
            'pending' => 'Függő',
            'expired' => 'Lejárt',
            'chargeback' => 'Visszaterhelés',
            'completed' => 'Befejezett',
            'refunded' => 'Visszatérítve',
            'error' => 'Hiba',
        ],
    ],

    'purchases' => [
        'title' => 'Vásárlások',
    ],

    'subscriptions' => [
        'title' => 'Előfizetések',
        'show' => 'Előfizetés #:subscription',

        'info' => 'Előfizetés információk',
        'error' => 'A folytatáshoz le kell mondania a kapcsolódó előfizetéseket, és meg kell várnia azok lejáratát.',
        'setup' => 'Az előfizetés csomag beállítható a csomag beállításokban, az ár terület allat van.',

        'status' => [
            'active' => 'Aktív',
            'canceled' => 'Törölt',
            'expired' => 'Lejárt',
        ],
    ],

    'settings' => [
        'title' => 'Bolt beállítások',
        'enable_home' => 'Kezdőlapon megjelenítés engedélyezése',
        'home_message' => 'Főoldal üzenet',
        'use_site_money' => 'Engedélyezd a vásárlást a webhely pénznemével.',
        'use_site_money_info' => 'Ha engedélyezve van, a boltban található csomagok csak weboldal pénznemével vásárolhatók meg. Annak érdekében, hogy a felhasználók feltölthessék számlájukat, ajánlatokat állíthat be a boltban. Nem kompatibilis vendégvásárlásokkal.',
        'webhook' => 'Discord Webhook URL-je',
        'webhook_info' => 'Amikor egy felhasználó fizetést végez, értesítést hoz létre ezen a webhookon. Üresen hagyva letiltod.',
        'commands' => 'Globális parancsok',
        'recent_payments' => 'Legutóbbi fizetések limitje az oldalsávban való megjelenítéshez (0-ra állítva letiltható)
',
        'display_amount' => 'A legutóbbi kifizetések során elköltött összeg és a legnépszerűbb ügyfél megjelenítése',
        'top_customer' => 'Top havi ügyfél megjelenítése az oldalsávban',
        'guest_purchases' => 'Lehetővé teszi a felhasználók számára, hogy bejelentkezés nélkül vásároljanak',
        'guest_purchases_info' => 'Ha engedélyezve van, a felhasználók bejelentkezhetnek felhasználónevükkel, és vendégként vásárolhatnak.',

        'terms_required' => 'Kötelező elfogadni a szolgáltatási feltételeket mielőtt vásárolsz',
        'terms' => 'Szolgáltatási feltételek',
        'terms_info' => 'Markdown formátumú hivatkozások, például <code>Én elfogadom a [Szolgáltatási feltételeket](https://example.com/terms) a boltnak.</code>',
    ],

    'variables' => [
        'title' => 'Változók',
        'edit' => 'Változó szerkeztése: :variable',
        'create' => 'Változó létrehozása',

        'info' => 'A változók olyan egyéni mezők, amelyeket hozzá lehet adni a csomagokhoz. Ezeket arra lehet használni, hogy a csomag megvásárlásakor további információkat kérjen a felhasználótól.',

        'name' => 'A változó belső neve, a létrehozás után nem módosítható.',
        'required' => 'Ez a változó kötelező?',
        'options' => 'Beállítások',

        'min' => 'Minimum Hossz',
        'max' => 'Maximum Hossz',
        'filter' => 'Szűrő',
        'alpha' => 'Csak Betűk',
        'alpha_num' => 'Csak Betúk & Számok',
        'regex' => 'Regex',

        'text' => 'Szöveg',
        'number' => 'Szám',
        'email' => 'Email cím',
        'checkbox' => 'Jelölőnégyzet',
        'dropdown' => 'Legördülő',
        'server' => 'Szerver',
    ],

    'logs' => [
        'shop-gateways' => [
            'created' => '#:id fizetési mód létrehozva',
            'updated' => '#:id fizetési mód frissítve',
            'deleted' => '#:id fizetési oldal törölve',
        ],

        'shop-packages' => [
            'created' => '#:id csomag létrehozva',
            'updated' => '#:id csomag frissítve',
            'deleted' => '#:id csomag törölve',
        ],

        'shop-offers' => [
            'created' => '#:id ajánlat létrehozva',
            'updated' => '#:id ajánlat frissítve',
            'deleted' => '#:id ajánlat törölve',
        ],

        'shop-giftcards' => [
            'used' => 'Használt ajándék kártya #:id (:amount)',
        ],

        'settings' => 'Bolt beállítások frissítve',
    ],

    'statistics' => [
        'title' => 'Statisztikák',
        'total' => 'Összesen',
        'recent' => 'Legutóbbi kifizetések',
        'count' => 'Kifizetések száma',
        'estimated' => 'Becsült bevétel',
        'month' => 'Kifizetések ebben a hónapban',
        'month_estimated' => 'Becsült bevétel ebben a hónapban',
    ],

];
