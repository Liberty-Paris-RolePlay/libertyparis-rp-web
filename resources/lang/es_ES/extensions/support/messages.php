<?php

return [
    'title' => 'Soporte',

    'seconds' => 'segundos',

    'fields' => [
        'subject' => 'Asunto',
        'ticket' => 'Ticket',
        'comment' => 'Comentario',
        'assignee' => 'Assignee',
    ],

    'actions' => [
        'create' => 'Abrir un nuevo ticket',
        'reopen' => 'Volver a abrir',
    ],

    'state' => [
        'open' => 'Pendiente',
        'closed' => 'Resuelto',
        'replied' => 'Respondido',
    ],

    'tickets' => [
        'closed' => 'Éste ticket ya ha sido resuelto.',

        'open' => 'Abrir un ticket',

        'notification' => 'Has recibido una respuesta en tu ticket de ayuda.',
        'delay' => 'Necesitas esperar :time antes de abrir un nuevo Ticket.',
        'info' => '<strong>:author</strong> creó este ticket en la categoría <strong>:category</strong> el :date.',
    ],

    'webhook' => [
        'ticket' => 'Ticket abierto',
        'comment' => 'Hay nuevas respuestas a un ticket',
        'closed' => 'Ticket cerrado',
    ],

    'mails' => [
        'comment' => [
            'subject' => 'Has recibido una respuesta en tu ticket de ayuda',
            'message' => 'Hola :user, tu ticket de soporte #:id obtuvo una nueva respuesta de :author.',
            'view' => 'Ver el ticket',
        ],
    ],

    'days' => 'días',
];
