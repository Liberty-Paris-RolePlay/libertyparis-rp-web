<?php

return [
    'nav' => [
        'title' => 'Tienda',
        'settings' => 'Ajustes',
        'packages' => 'Paquetes',
        'gateways' => 'Métodos de pago',
        'offers' => 'Ofertas',
        'coupons' => 'Cupones',
        'giftcards' => 'Tarjetas de regalo',
        'discounts' => 'Descuentos',
        'payments' => 'Pagos',
        'subscriptions' => 'Suscripciones',
        'variables' => 'Variables',
        'purchases' => 'Compras',
        'statistics' => 'Estadísticas',
    ],

    'permissions' => [
        'settings' => 'Administrar ajustes de tienda',
        'packages' => 'Administrar paquetes y categorías de tienda',
        'gateways' => 'Administrar pasarelas de pago de tienda',
        'promotions' => 'Administrar cupones de tienda y descuentos',
        'giftcards' => 'Administrar tarjetas de regalo de la tienda',
        'payments' => 'Crear y ver los pagos/compras y suscripciones de la tienda',
    ],

    'categories' => [
        'title' => 'Categorías',
        'edit' => 'Editar categoría :category',
        'create' => 'Crear categoría',

        'parent' => 'Categoría principal',
        'delete_error' => 'Una categoría con paquetes no puede ser eliminada.',

        'cumulate' => 'Recoger compras de esta categoría',
        'cumulate_info' => 'Los usuarios que ya hayan comprado un paquete en esta categoría obtendrán un descuento y sólo pagarán la diferencia al comprar un paquete más caro.',
        'cumulate_strict' => 'Evitar que los usuarios compren un paquete más barato que los comprados en esta categoría',
        'single_purchase' => 'Limitar al usuario a comprar un solo paquete de esta categoría',
        'enable' => 'Habilitar la categoría',
    ],

    'offers' => [
        'title' => 'Ofertas',
        'edit' => 'Editar oferta :offer',
        'create' => 'Crear oferta',

        'enable' => 'Habilitar esta oferta',
    ],

    'coupons' => [
        'title' => 'Cupones',
        'edit' => 'Editar cupón :cupón',
        'create' => 'Crear cupón',

        'global' => '¿El cupón debe estar activo en toda la tienda?',
        'cumulate' => 'Permite usar este cupón con otros cupones',
        'user_limit' => 'Límite de usuarios',
        'global_limit' => 'Límite global',
        'active' => 'Activo',
        'usage' => 'Bajo límite de uso',
        'enable' => 'Habilitar el cupón',
    ],

    'giftcards' => [
        'title' => 'Tarjetas de regalo',
        'edit' => 'Editar la tarjeta regalo :giftcard',
        'create' => 'Crear una tarjeta regalo',

        'global_limit' => 'Límite global',
        'active' => 'Activo',
        'enable' => 'Activar la tarjeta regalo',
        'pending' => 'Un pago está pendiente, el saldo podría no ser actualizado todavía.',
    ],

    'discounts' => [
        'title' => 'Descuentos',
        'edit' => 'Editar descuento :discount',
        'create' => 'Crear descuento',

        'global' => '¿El descuento debe estar activo en toda la tienda?',
        'active' => 'Activo',
        'enable' => 'Activar el descuento',
        'restricted' => 'Restringir este descuento solo a ciertos roles',
    ],

    'packages' => [
        'title' => 'Paquetes',
        'edit' => 'Editar paquete :package',
        'create' => 'Crear paquete',

        'every' => 'cada',
        'after' => 'después',

        'updated' => 'Los paquetes han sido actualizados.',

        'variables' => 'Variables personalizadas',
        'files' => 'Archivos descargables',
        'role' => 'Rol para establecer cuando el paquete expira',
        'money' => 'Dinero para entregar al usuario después de la compra',
        'has_giftcard' => 'Crear una tarjeta de regalo después de la compra y dársela al usuario',
        'giftcard_balance' => 'Saldo de la tarjeta de regalo',
        'giftcard_fixed' => 'Cantidad fija',
        'giftcard_dynamic' => 'Precio del paquete',
        'command' => 'El comando no debe comenzar con <code>/</code>. Puedes usar <code>{player}</code> para el nombre del jugador. Para los juegos de Steam, también puedes usar <code>{steam_id}</code> y <code>{steam_id_32}</code>. Los otros marcadores de posición disponibles son: :placeholders.',
        'has_user_limit' => 'Añadir un límite de compra individual por usuario para este paquete',
        'has_global_limit' => 'Añadir un límite global de compra para este paquete',
        'limit_period' => 'Período límite',
        'limits_no_expired' => 'Excluir paquetes caducados al calcular los límites de compra',
        'no_period' => 'Sin periodo',
        'custom_price' => 'Permitir al usuario elegir el precio a pagar (el precio del paquete será entonces el mínimo)',
        'enable_quantity' => 'Habilitar la cantidad',

        'billing' => 'Tipo de facturación',
        'billing_period' => 'Período de facturación',
        'one_off' => 'Pago único',
        'subscription' => 'Suscripción con renovación automática',
        'subscription_info' => 'Asegúrese de que su pasarela de pago soporta suscripciones. Cuando se crea una suscripción, al usuario se le cobrará el mismo precio hasta que se cancele la suscripción (cualquier descuento activo durante el primer pago se aplicará a los siguientes pagos).',
        'expiring' => 'Pago único con vencimiento',
        'expiring_info' => 'El producto se eliminará automáticamente después del período especificado.',
        'scheduler' => 'Las tareas CRON no están habilitadas, debe configurarlas para usar suscripciones y paquetes de caducidad, consulte la <a href="https://azuriom.com/docs/installation" target="_blank" rel="noopener norefferer">documentación</a> para más información.',

        'create_category' => 'Crear categoría',
        'create_package' => 'Crear paquete',

        'enable' => 'Habilitar este paquete',
        'ignore_quantity' => 'Ejecutar el comando sólo una vez por compra, independientemente de la cantidad (requiere una variable <code>{quantity}</code> en el comando).',
    ],

    'commands' => [
        'online' => 'Espere a que el jugador esté conectado antes de ejecutar el comando (requiere AzLink)',
        'offline' => 'Ejecutar el comando directamente, si el jugador está conectado o no',
        'servers' => 'Necesitas añadir al menos un servidor para crear un comando.',

        'trigger' => 'Disparador de comando',
        'command' => 'Comando',
        'condition' => 'Condición para ejecutar el comando',

        'triggers' => [
            'purchase' => 'Compra inicial',
            'expiration' => 'Después del vencimiento',
            'refund' => 'Pago reembolsado',
            'chargeback' => 'Devolución',
            'renewal' => 'Renovación de la suscripción',
        ],
    ],

    'gateways' => [
        'title' => 'Métodos de pago',
        'edit' => 'Editar método de pago :gateway',
        'create' => 'Añadir método de pago',

        'current' => 'Métodos de pago actuales',
        'add' => 'Añadir un nuevo método de pago',
        'info' => 'Si tienes problemas con los pagos al usar Cloudflare o un cortafuegos, intenta seguir los pasos en la <a href="https://azuriom.com/docs/faq" target="_blank" rel="noopener norefferer">FAQ</a>.',

        'country' => 'País',
        'sandbox' => 'Sandbox',
        'api-key' => 'Clave API',
        'token' => 'Token de acceso',
        'public-key' => 'Clave pública',
        'private-key' => 'Clave privada',
        'secret-key' => 'Clave secreta',
        'endpoint-secret' => 'Firmando secreto',
        'service-id' => 'ID del servicio',
        'client-id' => 'ID del cliente',
        'merchant-id' => 'ID de comerciante',
        'project-id' => 'ID del proyecto',
        'webhook_id' => 'ID de Webhook',
        'website_id' => 'ID de la Web',
        'env' => 'Entorno',

        'subscription' => 'Esta pasarela de pago soporta renovación automática de suscripción.',
        'no_subscription' => 'Esta pasarela de pago no soporta renovación automática de suscripción.',

        'paypal_email' => 'Dirección de correo de PayPal',
        'paypal_info' => 'Por favor, asegúrate de introducir la <strong>dirección de correo principal</strong> de la cuenta de PayPal.',
        'paypal_checkout' => 'En el panel de control de PayPal, en tu aplicación API, crea un webhook con la URL <code>:url</code> y selecciona los eventos <code>:events</code>.',
        'stripe_info' => 'En el panel de control de Stripe necesitas establecer la URL del webhook a <code>:url</code> y seleccionar los eventos: <code>:events</code>.',
        'paymentwall_info' => 'En el panel de control de PaymentWall necesitas establecer la URL de pingback a <code>:url</code>.',
        'xsolla' => 'En el panel Xsolla necesita establecer la URL del webhook a <code>:url</code>, activa \'ID externo de la transacción\' en la configuración de \'Paga la estación\', prueba los webhooks y luego activa \'Pagar\' en la configuración de \'Pagar Estación\'.',
        'skrill_email' => 'Dirección de correo de Skrill',
        'skrill_secret' => 'Palabra secreta',
        'skrill_info' => 'El ID del sitio web y la Palabra secreta se pueden encontrar en el panel de Skrill en "Configuración del desarrollador".',
        'mercadopago' => 'Las credenciales de Mercado Pago deben ser para la integración <strong>Checkout Pro</strong>.',

        'stripe_invoice' => 'Enable automatic invoice creation on Stripe',

        'enable' => 'Habilitar la entrada',
    ],

    'payments' => [
        'title' => 'Pagos',
        'show' => 'Pago #:payment',

        'info' => 'Información sobre el pago',
        'items' => 'Artículos comprados',

        'card' => 'Pagos de la tienda',

        'status' => [
            'pending' => 'Pendiente',
            'expired' => 'Expirado',
            'chargeback' => 'Contracargo',
            'completed' => 'Completado',
            'refunded' => 'Reembolsado',
            'error' => 'Error',
        ],
    ],

    'purchases' => [
        'title' => 'Compras',
    ],

    'subscriptions' => [
        'title' => 'Suscripciones',
        'show' => 'Suscripción #:subscription',

        'info' => 'Información de la suscripción',
        'error' => 'Para continuar, debes cancelar las suscripciones asociadas y esperar a que caduquen.',
        'setup' => 'El paquete de suscripción se puede configurar en la configuración de un paquete, justo bajo el campo precio.',

        'status' => [
            'active' => 'Activo',
            'canceled' => 'Cancelado',
            'expired' => 'Expirado',
        ],
    ],

    'settings' => [
        'title' => 'Los ajustes de la tienda',
        'enable_home' => 'Habilitar la página de inicio de la tienda',
        'home_message' => 'Mensaje de inicio',
        'use_site_money' => 'Habilitar compras con la moneda del sitio.',
        'use_site_money_info' => 'When enabled, the packages in the shop can only be purchased with website money. In order for users to credit their account, you can set up offers in the shop. Not compatible with guest purchases.',
        'webhook' => 'URL del Webbook de Discord',
        'webhook_info' => 'Cuando un usuario realiza un pago, creará una notificación en este webhook. Dejar en blanco para desactivar.',
        'commands' => 'Comandos globales',
        'recent_payments' => 'Límite de pagos recientes para mostrar en la barra lateral (establecer en 0 para desactivar)',
        'display_amount' => 'Mostrar la cantidad gastada en pagos recientes y clientes superiores',
        'top_customer' => 'Mostrar los principales clientes mensuales en la barra lateral',
        'guest_purchases' => 'Allow users to make a purchase without being logged in',
        'guest_purchases_info' => 'When enabled, users can make guest purchases by logging in with their username.',

        'terms_required' => 'Requiere que los usuarios acepten las condiciones de servicio antes de la compra',
        'terms' => 'Términos del servicio',
        'terms_info' => 'Enlaces en formato Markdown, por ejemplo: <code>Acepto los [términos de servicio](https://example.com/terms) de la tienda.</code>',
    ],

    'variables' => [
        'title' => 'Variables',
        'edit' => 'Editar variable :variable',
        'create' => 'Crea variable',

        'info' => 'Las variables son campos personalizados que se pueden añadir a los paquetes. Se pueden utilizar para solicitar información adicional al usuario al comprar un paquete.',

        'name' => 'El nombre interno de la variable, no se puede cambiar después de la creación.',
        'required' => '¿Esta variable debe ser requerida?',
        'options' => 'Opciones',

        'min' => 'Minimum Length',
        'max' => 'Maximum Length',
        'filter' => 'Filter',
        'alpha' => 'Only Letters',
        'alpha_num' => 'Only Letters & Numbers',
        'regex' => 'Regex',

        'text' => 'Texto',
        'number' => 'Numero',
        'email' => 'Correo electrónico',
        'checkbox' => 'Casilla de verificación',
        'dropdown' => '',
        'server' => 'Servidor',
    ],

    'logs' => [
        'shop-gateways' => [
            'created' => 'Metodo creado #:id',
            'updated' => 'Método de pago actualizado #:id',
            'deleted' => 'Método de pago eliminado #:id',
        ],

        'shop-packages' => [
            'created' => 'Paquete creado #:id',
            'updated' => 'Paquete actualizado #:id',
            'deleted' => 'Borrar paquete #:id',
        ],

        'shop-offers' => [
            'created' => 'Crear oferta #:id',
            'updated' => 'Oferta actualizada #:id',
            'deleted' => 'Oferta eliminada #:id',
        ],

        'shop-giftcards' => [
            'used' => 'Tarjeta de regalo #:id (:amount)',
        ],

        'settings' => 'Ajustes de tienda actualizados',
    ],

    'statistics' => [
        'title' => 'Estadísticas',
        'total' => 'Total',
        'recent' => 'Pagos recientes',
        'count' => 'Contador de pagos',
        'estimated' => 'Ganancias estimadas',
        'month' => 'Pagos durante este mes',
        'month_estimated' => 'Ganancias estimadas en este mes',
    ],

];
