<?php

return [
    'payment' => [
        'subject' => 'Gracias por su compra',
        'intro' => 'Gracias por tu compra, :user. Tu pago ha sido procesado y recibirás tus productos en el servidor a la brevedad.',
        'total' => 'Monto total: :total',
        'transaction' => 'Transacción: :transaction (:gateway)',
        'date' => 'Fecha: :date',
        'subscription' => 'Este pago es para una suscripción iniciada el :date, puedes administrarlo en tu perfil.',
        'profile' => 'Ir al perfil',
    ],

    'giftcard' => [
        'subject' => 'Tu código de tarjeta regalo',
        'intro' => '¡Gracias por su compra! Su tarjeta de regalo ya está disponible.',
        'code' => 'Código: :code',
        'balance' => 'Balance: :balance',
    ],

    'file' => [
        'subject' => 'Su enlace de descarga',
        'intro' => '¡Gracias :user por tu compra! El enlace de descarga para tu compra está disponible a continuación.',
    ],
];
