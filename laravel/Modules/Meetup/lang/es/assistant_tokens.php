<?php

declare(strict_types=1);

// Pagina "Collega un assistente AI" (Http/Livewire/AssistantTokens, livewire/assistant-tokens.blade.php).
return [
    'intro' => 'Con un token personal, Claude, Cursor y otros asistentes compatibles con MCP pueden buscar meetups e inscribirte en tu nombre, con las mismas reglas del sitio.',
    'server' => [
        'title' => 'Dirección del servidor',
        'help' => 'En tu asistente añade un servidor MCP de tipo HTTP con esta dirección y el token como cabecera Authorization: Bearer.',
    ],
    'create' => [
        'title' => 'Nuevo token',
        'description' => 'Ponle al token el nombre del asistente o del ordenador donde lo usas: así sabrás qué revocar.',
        'submit' => 'Crear el token',
        'unverified' => 'Para crear un token primero debes confirmar tu correo.',
        'verify_link' => 'Reenviar el enlace de confirmación',
    ],
    'fields' => [
        'name' => 'Nombre del token',
    ],
    'placeholders' => [
        'name' => 'P. ej. Claude en el portátil',
    ],
    'created' => [
        'title' => 'Token creado: cópialo ahora',
        'warning' => 'Por seguridad no volveremos a mostrarlo. Si lo pierdes, revócalo y crea otro.',
        'label' => 'Token para :name',
        'copy' => 'Copiar el token',
        'copied' => 'Copiado',
        'config' => 'Ejemplo de configuración',
        'done' => 'Listo, ya lo he copiado',
    ],
    'list' => [
        'title' => 'Tokens activos',
        'empty' => 'Aún no tienes ningún token: ningún asistente puede usar el sitio en tu nombre.',
        'created_at' => 'Creado el :date',
        'expires_at' => 'caduca el :date',
        'revoke' => 'Revocar',
        'revoke_confirm' => '¿Revocar este token? El asistente que lo usa dejará de funcionar al instante.',
        'revoked' => 'Token revocado.',
    ],
    'safety' => 'Trata el token como una contraseña: quien lo tenga puede inscribirte y cancelar tus inscripciones. El asistente siempre pide confirmación antes de hacerlo.',
    'back' => 'Volver a Editar el perfil',
    'link' => [
        'title' => 'Asistentes de IA',
        'description' => 'Conecta Claude, Cursor u otro asistente a tu cuenta para buscar meetups e inscribirte.',
        'action' => 'Conectar un asistente de IA',
    ],
];
