<?php

return [
    'title' => '投票',

    'sections' => [
        'vote' => '投票',
        'top' => '热门投票',
        'rewards' => '奖励',
    ],

    'fields' => [
        'chances' => '概率',
        'commands' => '命令',
        'reward' => '奖励',
        'rewards' => '奖励',
        'servers' => '服务器',
        'site' => '站点',
        'votes' => '所得票数',
    ],

    'errors' => [
        'user' => '该用户不存在.',
        'site' => '目前没有可用的投票站点.',
        'delay' => '你已经投过票了, 你可以在 :time 后再次投票.',
    ],

    'votes' => '您已在本月投票了 :count 次.',

    'server' => '选择接收奖励的服务器.',

    'success' => '您的投票已被记录, 您很快会收到您的奖励 « :reward »!',

    'notifications' => [
        'top' => '恭喜, 您收到了 ":reward" 作为本月得票数第 :position 名的奖励!',
    ],
];
