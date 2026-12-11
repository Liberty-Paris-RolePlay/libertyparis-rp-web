<?php

return [
    'title' => '추천',

    'sections' => [
        'vote' => '추천',
        'top' => '최고 추천',
        'rewards' => '보상',
    ],

    'fields' => [
        'chances' => '확률',
        'commands' => '명령어',
        'reward' => 'Reward',
        'rewards' => '보상',
        'servers' => '서버',
        'site' => 'Site',
        'votes' => '추천',
    ],

    'errors' => [
        'user' => 'This user doesn\'t exist.',
        'site' => '현재 사용 가능한 추천 사이트가 없습니다.',
        'delay' => 'You already voted, you can vote again in :time.',
    ],

    'votes' => 'You have voted :count time this month.|You have voted :count times this month.',

    'server' => 'Choose the server on which to receive the reward.',

    'success' => 'Your vote has been taken into account, you will soon receive the reward ":reward"!',

    'notifications' => [
        'top' => 'Congratulations, you have received ":reward" for being the #:position top voter of the month!',
    ],
];
