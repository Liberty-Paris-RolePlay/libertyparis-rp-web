<?php

return [
    'title' => 'Głosowanie',

    'sections' => [
        'vote' => 'Głosowania',
        'top' => 'Najwięcej Głosów',
        'rewards' => 'Nagrody',
    ],

    'fields' => [
        'chances' => 'Szanse',
        'commands' => 'Komendy',
        'reward' => 'Nagroda',
        'rewards' => 'Nagrody',
        'servers' => 'Serwery',
        'site' => 'Strona',
        'votes' => 'Głosy',
    ],

    'errors' => [
        'user' => 'Ten użytkownik nie istnieje.',
        'site' => 'Brak dostępnych stron do głosowania.',
        'delay' => 'Już głosowałeś, możesz zagłosować ponownie za :time.',
    ],

    'votes' => 'Głosowałeś :count raz w tym miesiącu.|Głosowałeś :count razy w tym miesiącu.',

    'server' => 'Wybierz serwer, na którym chcesz otrzymać nagrodę.',

    'success' => 'Twój głos został uwzględniony, wkrótce otrzymasz nagrodę « :reward »!',

    'notifications' => [
        'top' => 'Gratulacje, otrzymałeś ":reward" za bycie #:position osobą z największą ilością głosów w tym miesiącu!',
    ],
];
