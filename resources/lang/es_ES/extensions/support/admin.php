<?php

return [
    'title' => 'Soporte',

    'categories' => [
        'title' => 'Categorías',
        'edit' => 'Editar categoría #:categoría',
        'create' => 'Crear categoría',

        'delete_empty' => 'La categoría contiene tickets y no se puede eliminar.',
    ],

    'tickets' => [
        'title' => 'Tickets',
        'show' => 'Ticket #:ticket - :name',
        'create' => 'Crear ticket',

        'open' => 'Abierto ticket',
        'assign' => 'Assign yourself',
        'assigned' => 'Assigned to :assignee',
        'clear_assignee' => 'Clear assignee',

        'all' => 'Assigned and unassigned',
        'unassigned' => 'Unassigned',
        'self' => 'Assigned to me',
    ],

    'permissions' => [
        'tickets' => 'Ver y administrar tickets de soporte',
        'categories' => 'Ver y administrar categorías de soporte',
    ],

    'fields' => [
        'title' => 'Campos de plantilla de ticket',
        'info' => 'Se utiliza una plantilla de ticket para definir los campos que se mostrarán al crear un ticket en lugar de un campo de texto libre.',
        'required' => '¿Es necesario este campo?',
        'options' => 'Opciones',

        'text' => 'Texto',
        'textarea' => 'Textarea (multiples lineas)',
        'number' => 'Número',
        'email' => '',
        'checkbox' => 'Casillas de verificación',
        'dropdown' => 'Menú Desplegable',
    ],

    'settings' => [
        'title' => 'Ajustes de soporte',
        'home_message' => 'Mensaje de inicio',
        'delay' => 'Retraso entre dos tickets',
        'webhook' => 'URL del Webbook de Discord',
        'webhook_info' => 'Cuando un usuario crea un ticket o añade un comentario, creará una notificación en este webhook. Dejar en blanco para desactivar',
        'scheduler' => 'Cuando las tareas CRON están configuradas, los tickets pueden cerrarse automáticamente después de un cierto tiempo.',
        'auto_close' => 'Retraso antes de cerrar automáticamente tickets',
        'auto_close_info' => 'Cuando un ticket no reciba respuesta durante este tiempo, se cerrará automáticamente. Dejar en blanco para desactivarlo.',
        'reopen' => 'Permitir a los usuarios reabrir un ticket cerrado.',
    ],

    'logs' => [
        'tickets' => [
            'reopened' => 'Reabierto ticket #:id',
            'closed' => 'Ticket cerrado #:id',
        ],
    ],
];
