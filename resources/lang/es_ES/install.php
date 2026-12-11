<?php

return [
    'title' => 'Instalación',

    'welcome' => 'Azuriom es el CMS de juegos de <strong>nueva generación</strong>, es <strong>gratis</strong> y <strong>de código abierto</strong>, y es una alternativa <strong>moderna, confiable, rápida y segura</strong> a los CMS existentes, para que puedas tener la <strong>mejor experiencia web posible</strong>.',

    'back' => 'Atrás',

    'requirements' => [
        'php' => 'PHP :version o superior',
        'writable' => 'Permiso de escritura',
        'rewrite' => 'Reescritura de URL habilitada',
        'extension' => 'Extensión :extension',
        'function' => 'Función :function habilitada',
        '64bit' => '64-bit PHP',

        'refresh' => 'Actualizar requisitos',
        'success' => '¡Azuriom está listo para ser configurado!',
        'missing' => 'Su servidor no tiene los requisitos necesarios para instalar Azuriom.',

        'help' => [
            'writable' => 'Puedes intentar este comando para conceder permisos de escritura: <code>:command</code>.',
            'rewrite' => 'Puede seguir las instrucciones en <a href="https://azuriom.com/docs/installation" target="_blank" rel="noopener noreferrer">nuestra documentación</a> para habilitar la reescritura de URL.',
            'htaccess' => 'Falta el archivo <code>.htaccess</code> o <code>public/.htaccess</code>. Asegúrate de que has habilitado archivos ocultos y que el archivo está presente.',
            'extension' => 'Puede probar este comando para instalar las extensiones PHP faltantes: <code>:command</code>.<br>Una vez hecho, reinicie Apache o Nginx.',
            'function' => 'Necesitas habilitar esta función en el archivo php.ini de PHP editando el valor de <code>disable_functions</code>.',
        ],
    ],

    'database' => [
        'title' => 'Base de datos',

        'type' => 'Tipo',
        'host' => 'Host',
        'port' => 'Puerto',
        'database' => 'Base de datos',
        'user' => 'Usuario',
        'password' => 'Contraseña',

        'warn' => 'Este tipo de base de datos no es recomendable y sólo debe ser utilizado cuando no es posible hacer lo contrario.',
    ],

    'game' => [
        'title' => 'Juego',

        'locale' => 'Local',

        'warn' => 'Ten cuidado Una vez que la instalación esté terminada, no será posible cambiar el juego ni el método de inicio de sesión sin reinstalar Azuriom completamente.',

        'install' => 'Instalar',

        'user' => [
            'title' => 'Cuenta de administrador',

            'name' => 'Nombre',
            'email' => 'Dirección de E-mail',
            'password' => 'Contraseña',
            'password_confirm' => 'Confirmar contraseña',
        ],

        'minecraft' => [
            'premium' => 'Iniciar sesión con la cuenta de Microsoft (más segura pero requiere haber comprado Minecraft)',
        ],

        'steam' => [
            'profile' => 'URL del perfil de Steam',
            'profile_info' => 'Este usuario de Steam será administrador en el sitio.',

            'key' => 'Clave API de Steam',
            'key_info' => 'Puedes encontrar tu clave API de Steam en <a href="https://steamcommunity.com/dev/apikey" target="_blank" rel="noopener noreferrer">Steam</a>.',
        ],

        'epic' => [
            'id' => 'ID Epic Games de tu cuenta',
            'id_info' => 'Este usuario será administrador en el sitio. Puedes encontrar tu ID Epic en tu <a href="https://www.epicgames.com/account/personal" target="_blank" rel="noopener noreferrer">cuenta de Epic Games</a>.',

            'client_id' => 'ID Cliente de Epic Games',
            'client_secret' => 'Llave Secreta de Epic Games',

            'steps' => 'Para obtener el ID del cliente y la llave secreta, siga estos pasos:',
            'step_1' => 'Sigue el <a href="https://dev.epicgames.com/portal/" target="_blank" rel="noopener noreferrer">Portal de desarrollo de Epic Games</a> y crear un nuevo producto.',
            'step_2' => 'En la configuración del producto, en la pestaña "Clientes", crea un nuevo cliente con el tipo de política "GameClient" y la siguiente URL de redirección: <code>:redireccionar</code>',
            'step_3' => 'Puede encontrar el ID del cliente y la llave secreta del cliente en la configuración del cliente (Editar a la derecha del cliente).',
        ],
    ],

    'success' => [
        'thanks' => '¡Gracias por elegir Azuriom !',
        'success' => 'Tu sitio web ha sido instalado con éxito, ahora puedes usar tu sitio web y hacer algo increíble!',
        'go' => 'Comenzar',
        'support' => 'Si aprecias Azuriom y el trabajo que proporcionamos, no olvides <a href="https://azuriom.com/support-us" target="_blank" rel="noopener noreferrer">apoyarnos</a>.',
    ],
];
