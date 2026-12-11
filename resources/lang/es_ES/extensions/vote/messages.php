<?php

return [
    'title' => 'Votar',

    'sections' => [
        'vote' => 'Voto',
        'top' => 'Podio de votos',
        'rewards' => 'Recompensas',
    ],

    'fields' => [
        'chances' => 'Probabilidades',
        'commands' => 'Comandos',
        'reward' => 'Recompensa',
        'rewards' => 'Recompensas',
        'servers' => 'Servidores',
        'site' => 'Sitio',
        'votes' => 'Votos',
    ],

    'errors' => [
        'user' => 'Este usuario no existe.',
        'site' => 'No hay disponible ningún sitio para votar actualmente.',
        'delay' => '¡Ya has votado, puedes votar de nuevo en :time !',
    ],

    'votes' => 'Ha votado :count tiempo este mes. | Ha votado :count veces este mes.',

    'server' => 'Elija el servidor en el que recibir la recompensa.',

    'success' => 'Tu voto ha sido tenido en cuenta, ¡pronto recibirás la recompensa « :reward »!',

    'notifications' => [
        'top' => '¡Felicidades, has recibido ":reward" por ser el votante #:position del mes!',
    ],
];
