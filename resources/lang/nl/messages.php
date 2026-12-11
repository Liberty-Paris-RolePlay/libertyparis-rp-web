<?php

return [

    'lang' => 'Nederlands',

    'date' => [
        'default' => 'j F Y',
        'full' => 'j F Y \o\m G:i \u\u\r',
        'compact' => 'd/m/Y \o\m G:i \u\u\r',
    ],

    'nav' => [
        'toggle' => 'Wissel navigatie',
        'profile' => 'Profiel',
        'admin' => 'Beheerdersdashboard',
    ],

    'actions' => [
        'add' => 'Toevoegen',
        'back' => 'Terug',
        'browse' => 'Bladeren',
        'cancel' => 'Annuleer',
        'choose_file' => 'Bestand selecteren',
        'close' => 'Sluiten',
        'collapse' => 'Collapse',
        'comment' => 'Reageer',
        'continue' => 'Doorgaan',
        'copy' => 'Kopieer',
        'create' => 'Creëer',
        'delete' => 'Verwijder',
        'disable' => 'Uitschakelen',
        'download' => 'Download',
        'duplicate' => 'Dupliceren',
        'edit' => 'Bewerken',
        'enable' => 'Inschakelen',
        'expand' => 'Expand',
        'generate' => 'Genereren',
        'install' => 'Installeren',
        'move' => 'Move',
        'refresh' => 'Vernieuwen',
        'reload' => 'Herlaad',
        'remove' => 'Verwijderen',
        'save' => 'Opslaan',
        'search' => 'Zoek',
        'send' => 'Verstuur',
        'show' => 'Weergeven',
        'sort' => 'Sort',
        'update' => 'Bijwerken',
        'upload' => 'Upload',
    ],

    'fields' => [
        'action' => 'Actie',
        'address' => 'Adres',
        'author' => 'Auteur',
        'category' => 'Categorie',
        'color' => 'Kleur',
        'content' => 'Inhoud',
        'date' => 'Datum',
        'description' => 'Beschrijving',
        'enabled' => 'Ingeschakeld',
        'file' => 'Bestand',
        'game' => 'Spel',
        'icon' => 'Icon',
        'image' => 'Afbeelding',
        'link' => 'Link',
        'money' => 'Geld',
        'name' => 'Naam',
        'permissions' => 'Permissies',
        'port' => 'Poort',
        'price' => 'Prijs',
        'published_at' => 'Gepubliceerd op',
        'quantity' => 'Hoeveelheid',
        'role' => 'Rol',
        'server' => 'Server',
        'short_description' => 'Korte omschrijving',
        'slug' => 'Slug',
        'status' => 'Status',
        'title' => 'Titel',
        'type' => 'Type',
        'url' => 'URL',
        'user' => 'Gebruiker',
        'value' => 'Waarde',
        'version' => 'Versie',
    ],

    'status' => [
        'success' => 'De actie is succesvol voltooid!',
        'error' => 'Er is een fout opgetreden: :error',
    ],

    'range' => [
        'days' => 'Per dag',
        'months' => 'Per maand',
    ],

    'loading' => 'Laden...',
    'select' => 'Select...',

    'yes' => 'Ja',
    'no' => 'Nee',
    'unknown' => 'Onbekend',
    'other' => 'Overig',
    'none' => 'Geen',
    'copied' => 'Gekopieerd',
    'icons' => 'U kunt de lijst met beschikbare icons vinden op <a href="https://icons.getbootstrap.com/" target="_blank" rel="noopener noreferrer">Bootstrap Icons</a>.',

    'home' => 'Home',
    'servers' => 'Servers',
    'news' => 'Nieuws',
    'welcome' => 'Welkom op :name',
    'copyright' => 'Aangedreven door <a href="https://azuriom.com" target="_blank" rel="noopener noreferrer">Azuriom</a>.',

    'maintenance' => [
        'title' => 'Onderhoud',
        'message' => 'De website is momenteel in onderhoud.',
    ],

    'theme' => [
        'light' => 'Licht thema',
        'dark' => 'Donker thema',
    ],

    'captcha' => 'De captcha verificatie is mislukt, probeer het opnieuw.',

    'notifications' => [
        'notifications' => 'Meldingen',
        'read' => 'Markeer als gelezen',
        'empty' => 'U heeft geen ongelezen meldingen.',
        'level' => 'Niveau',
        'info' => 'Informatie',
        'warning' => 'Waarschuwing',
        'danger' => 'Gevaarlijk',
        'success' => 'Geslaagd',
    ],

    'clipboard' => [
        'copied' => 'Gekopieerd!',
        'error' => 'CTRL + C om te kopiëren',
    ],

    'server' => [
        'join' => 'Neem deel',
        'total' => ':count/:max speler|:count/:max online spelers',
        'online' => ':count online speler|:count online spelers',
        'offline' => 'De server is momenteel offline.',
    ],

    'profile' => [
        'title' => 'Mijn profiel',
        'change_email' => 'E-mailadres wijzigen',
        'change_password' => 'Wachtwoord wijzigen',
        'change_name' => 'Gebruikersnaam wijzigen',
        'change_avatar' => 'Change Avatar',
        'delete_avatar' => 'Delete Avatar',

        'email_limit' => 'You cannot change your email address currently, please try again in few minutes.',

        'avatar' => 'The avatar must be square and have a minimum size of :size pixels.',

        'delete' => [
            'btn' => 'Verwijder mijn account',
            'title' => 'Account verwijderen',
            'info' => 'Hiermee worden uw account en bijbehorende gegevens permanent verwijderd. Deze actie kan niet ongedaan worden gemaakt.',
            'email' => 'We sturen u een bevestigingsmail om deze actie te bevestigen.',
            'sent' => 'Een bevestiging link is verstuurd naar uw e-mailadres.',
            'success' => 'Uw account is succesvol verwijderd!',
        ],

        'email_verification' => 'Uw e-mailadres is niet geverifieerd, controleer uw e-mail voor een verificatie link.',
        'updated' => 'Uw profiel is bijgewerkt.',

        'info' => [
            'role' => 'Rol: :role',
            'register' => 'Geregistreerd: :date',
            'money' => 'Geld: :money',
            '2fa' => 'Twee Factor Authenticatie (2FA)',
            'discord' => 'Gekoppeld Discord account: :user',
        ],

        '2fa' => [
            'enable' => '2FA inschakelen',
            'disable' => 'Schakel 2FA uit',
            'manage' => '2FA beheren',
            'info' => 'Scan de QR-code hierboven met een twee factor authenticatie app op uw telefoon zoals <a href="https://authy.com/" target="_blank" rel="noopener norefferer">Authy</a>, <a href="https://secrets.app/" target="_blank" rel="noopener norefferer">Secrets</a> of Google Authenticator.',
            'secret' => 'Geheime sleutel: :secret',
            'title' => 'Twee Factor Authenticatie',
            'codes' => 'Herstelcodes tonen',
            'code' => 'Code',
            'enabled' => 'Twee Factor Authenticatie is momenteel ingeschakeld. Vergeet niet uw herstelcodes op te slaan!',
            'disabled' => 'Twee Factor Authenticatie is uitgeschakeld.',
        ],

        'discord' => [
            'link' => 'Koppel aan Discord',
            'unlink' => 'Ontkoppel van Discord',
            'linked' => 'Uw Discord account is met succes gekoppeld.',
        ],

        'money_transfer' => [
            'title' => 'Overschrijving',
            'user' => 'Deze gebruiker is niet gevonden.',
            'balance' => 'U heeft niet genoeg geld om deze overboeking te maken.',
            'success' => 'Het geld is succesvol verzonden.',
            'notification' => ':user heeft je :money gestuurd.',
        ],
    ],

    'posts' => [
        'posts' => 'Aankondigingen',
        'posted' => 'Geplaatst op :date door :user',
        'unpublished' => 'Dit bericht is nog niet gepubliceerd.',
        'read' => 'Lees meer',
    ],

    'comments' => [
        'create' => 'Laat een reactie achter',
        'guest' => 'Je moet ingelogd zijn om een reactie achter te laten.',
        'author' => '<strong>:user</strong> heeft gereageerd op :date',
        'content' => 'Uw reactie',
        'delete' => 'Verwijderen?',
        'delete_confirm' => 'Weet u zeker dat u deze opmerking wilt verwijderen?',
    ],

    'auto' => 'Automatic',

    'likes' => 'Likes: :count',

    'markdown' => [
        'init' => 'Voeg bestanden toe door te slepen of te plakken vanaf het klembord.',
        'drag' => 'Plaats afbeelding om te uploaden.',
        'drop' => 'Afbeelding uploaden #images_names#...',
        'progress' => 'Uploaden #file_name#: #progress#%',
        'uploaded' => 'Geüpload #image_name#',

        'size' => 'Afbeelding #image_name# is te groot (#image_size#).\nMaximale bestandsgrootte is #image_max_size#.',
        'error' => 'Er ging iets mis bij het uploaden van de afbeelding #image_name#.',
    ],

    'info' => 'More information',

    'discord_roles' => [
        'id' => [
            'name' => 'Rol ID',
            'description' => 'ID van de rol op de website.',
        ],

        'power' => [
            'name' => 'Rol Macht',
            'description' => 'Macht van de rol op de website gelijk aan of groter dan',
        ],
    ],
];
