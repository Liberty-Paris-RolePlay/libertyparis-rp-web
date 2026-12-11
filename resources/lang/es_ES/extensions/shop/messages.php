<?php

return [
    'title' => 'Tienda',
    'welcome' => '¡Bienvenido a la tienda!',

    'buy' => 'Comprar',

    'free' => 'Gratis',

    'periods' => [
        'hours' => 'hora',
        'days' => 'días',
        'weeks' => 'semanas',
        'months' => 'meses',
        'years' => 'años',
    ],

    'fields' => [
        'balance' => 'Saldo',
        'category' => 'Categoría',
        'code' => 'Código',
        'commands' => 'Comandos',
        'currency' => 'Divisa',
        'discount' => 'Descuento',
        'expire_date' => 'Fecha de expiración',
        'gateways' => 'Métodos de pago',
        'global_limit' => 'Límite global de compra',
        'original_balance' => 'Saldo original',
        'package' => 'Paquete',
        'packages' => 'Paquetes',
        'payment_id' => 'ID de pago',
        'payments' => 'Pagos',
        'price' => 'Precio',
        'quantity' => 'Cantidad',
        'renewal_date' => 'Fecha de renovación',
        'required' => 'Requerido',
        'required_packages' => 'Paquetes requeridos',
        'required_roles' => 'Rol requerido',
        'role' => 'Rol a establecer después de la compra',
        'start_date' => 'Fecha de inicio',
        'subscription' => 'Suscripción',
        'subscription_id' => 'ID de suscripción',
        'total' => 'Total',
        'user_id' => 'ID del usuario',
        'user_limit' => 'Límite de compras por usuario',
    ],

    'actions' => [
        'subscribe' => 'Suscribirse',
        'manage' => 'Gestionar suscripción',
        'move' => 'Mover',
    ],

    'goal' => [
        'title' => 'Objetivo del mes',
        'progress' => ':count% completado',
    ],

    'recent' => [
        'title' => 'Pagos recientes',
        'empty' => 'No hay pagos recientes',
    ],

    'top' => [
        'title' => 'Top clientes',
    ],

    'cart' => [
        'title' => 'Carrito',
        'success' => 'Su compra se ha completado correctamente.',
        'guest' => 'Debes iniciar sesión para poder realizar compras en la tienda.',
        'empty' => 'Tu carrito de compras está vacío.',
        'checkout' => 'Pagar',
        'clear' => 'Vaciar el carrito',
        'pay' => 'Pagar',
        'back' => 'Volver a la tienda',
        'total' => 'Total: :total',
        'payable_total' => 'Total a pagar: :total',
        'credit' => 'Crédito',
        'added' => 'The package has been added to your cart. <a href=":cart">View cart to proceed to payment</a>.',

        'confirm' => [
            'title' => '¿Pagar?',
            'price' => '¿Estás seguro de que quieres comprar este carrito por :price?',
        ],

        'errors' => [
            'money' => 'No tienes suficiente dinero para hacer esta compra.',
            'execute' => 'Se ha producido un error inesperado durante el pago, se reembolsará su compra.',
        ],
    ],

    'coupons' => [
        'title' => 'Cupones',
        'add' => 'Añadir un cupón',
        'error' => 'Este cupón no existe, ha caducado o ya no se puede utilizar.',
        'cumulate' => 'No puedes usar este cupón con otro cupón.',
    ],

    'payment' => [
        'title' => 'Pago',
        'manual' => 'Pago manual',

        'empty' => 'Lo sentimos, no hay métodos de pago disponibles; intenta de nuevo más tarde.',

        'info' => 'Compra #:id en el sitio :website',
        'subscription' => ':package - Suscripción (Usuario #:user)',
        'error' => 'Ocurrió un error al procesar tu pago, intenta de nuevo más tarde.',
        'giftcards' => 'Tarjetas de regalo',

        'success' => 'Pago completado, recibirás tu compra en el juego en menos de un minuto.',
        'pending' => 'Pago pendiente, recibirás tu compra en el juego una vez confirmado el pago.',

        'price' => 'Price: :price',
        'variables' => 'Variables:',

        'webhook' => 'Shop Payment #:id',
        'webhook_chargeback' => 'Shop Payment #:id - Chargeback',
        'webhook_refund' => 'Shop Payment #:id - Refunded',
    ],

    'categories' => [
        'empty' => 'Esta categoría está vacía.',
    ],

    'packages' => [
        'limit' => '¡Vaya! Parece que has comprado el máximo de paquetes disponibles por usuario.',
        'requirements' => 'No tienes los requisitos para comprar este paquete.',
        'cumulate' => 'No puedes comprar este paquete con otro de la misma categoría en la misma compra.',
        'file' => 'Haga clic aquí para descargar el archivo :file',
    ],

    'offers' => [
        'gateway' => 'Tipo de pago',
        'amount' => 'Cantidad',

        'empty' => 'Lo sentimos, no hay ofertas disponibles actualmente.',
    ],

    'profile' => [
        'payments' => 'Tus pagos',
        'subscriptions' => 'Tus suscripciones',
        'money' => 'Dinero: :balance',
    ],

    'giftcards' => [
        'title' => 'Tarjetas de regalo',
        'error' => 'Esta tarjeta de regalo no existe, ha expirado o ya no puede ser utilizada.',
        'add' => 'Añadir un vale de regalo',
        'notification' => 'Has recibido una tarjeta de regalo, el código es :code (:balance).',
        'pending' => 'Ya se ha iniciado un pago para esta tarjeta de regalo. Complete el pago o espere unos minutos.',
    ],
];
