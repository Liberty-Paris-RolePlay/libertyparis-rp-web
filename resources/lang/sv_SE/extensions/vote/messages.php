<?php

return [
    'title' => 'Rösta',

    'sections' => [
        'vote' => 'Rösta',
        'top' => 'Flest röster',
        'rewards' => 'Belöningar',
    ],

    'fields' => [
        'chances' => 'Chanser',
        'commands' => 'Kommandon',
        'reward' => 'Reward',
        'rewards' => 'Belöningar',
        'servers' => 'Servrar',
        'site' => 'Site',
        'votes' => 'Röster',
    ],

    'errors' => [
        'user' => 'This user doesn\'t exist.',
        'site' => 'Ingen röstningssida är tillgänglig för tillfället.',
        'delay' => 'You already voted, you can vote again in :time.',
    ],

    'votes' => 'You have voted :count time this month.|You have voted :count times this month.',

    'server' => 'Choose the server on which to receive the reward.',

    'success' => 'Din röst har beaktats, du kommer snart att få belöningen « :belöning »!',

    'notifications' => [
        'top' => 'Congratulations, you have received ":reward" for being the #:position top voter of the month!',
    ],
];
