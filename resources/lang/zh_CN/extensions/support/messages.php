<?php

return [
    'title' => '支持',

    'seconds' => '秒',

    'fields' => [
        'subject' => '主题',
        'ticket' => '工单',
        'comment' => '评论',
        'assignee' => 'Assignee',
    ],

    'actions' => [
        'create' => '创建一个新的工单',
        'reopen' => '重新开启',
    ],

    'state' => [
        'open' => '开启',
        'closed' => '关闭',
        'replied' => '已回复',
    ],

    'tickets' => [
        'closed' => '此工单已关闭.',

        'open' => '创建工单',

        'notification' => '您的工单有新的回复.',
        'delay' => '您需要等待 :time 才能创建新的工单.',
        'info' => '<strong>:author</strong> 于 :date 创建了类别为 <strong>:category</strong> 的工单',
    ],

    'webhook' => [
        'ticket' => '关于支持的新工单',
        'comment' => '关于支持的新评论',
        'closed' => '工单已关闭',
    ],

    'mails' => [
        'comment' => [
            'subject' => '您的工单有新的回复',
            'message' => '您好 :user，您的工单 #:id 已由 :author 回复.',
            'view' => '查看工单',
        ],
    ],

    'days' => '天',
];
