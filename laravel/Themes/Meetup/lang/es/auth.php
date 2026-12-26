<?php

declare(strict_types=1);

return [
    'layout' => [
        'privacy' => [
            'label' => 'Privacidad',
        ],
        'legal_notes' => [
            'label' => 'Avisos legales',
        ],
        'accessibility' => [
            'label' => 'Declaración de accesibilidad',
        ],
        'support' => [
            'title' => 'Asistencia',
        ],
        'guide' => [
            'label' => 'Guía',
        ],
        'agid_compliance' => [
            'message' => 'Conforme con las directrices de AGID para los servicios digitales de la Administración Pública',
        ],
    ],
    'register' => [
        // Vantaggi accanto al modulo di registrazione (prima in gdpr::register, tolti dal modulo condiviso)
        'benefits' => [
            'heading' => 'Por qué registrarse',
            'community' => ['title' => 'Únete a la comunidad', 'cta' => 'Inscripción gratuita a todos los meetups'],
            'tutorials' => ['title' => 'Charlas y talleres', 'cta' => 'Aprende de quien usa Laravel cada día'],
            'networking' => ['title' => 'Networking', 'cta' => 'Conoce a otros desarrolladores con una pizza'],
        ],
        'toggle_password' => [
            'label' => 'Alternar la visibilidad de la contraseña',
        ],
        'required' => [
            'label' => 'Obligatorio',
        ],
    ],
    'logout' => [
        'in_progress' => 'Cerrando sesión…',
        'goodbye' => [
            'message' => 'Hasta pronto',
        ],
    ],
    'password' => [
        'reset' => [
            'title' => 'Elige una nueva contraseña',
            'label' => 'Restablecer contraseña',
            'subtitle' => 'Al menos :min caracteres, con mayúsculas, minúsculas, un número y un símbolo. Al guardarla entrarás directamente.',
            'email' => 'Email',
            'password' => 'Nueva contraseña',
            'password_confirmation' => 'Repite la nueva contraseña',
            'submit' => 'Guardar contraseña',
        ],
        'email' => [
            'label' => 'Dirección de correo electrónico',
        ],
        'confirm_field' => [
            'label' => 'Confirmar contraseña',
        ],
        'confirm' => [
            'title' => 'Confirma tu contraseña',
            'message' => 'Confirma tu contraseña antes de continuar',
            'label' => 'Confirmar contraseña',
            'subtitle' => 'Zona protegida: vuelve a escribir tu contraseña para continuar.',
            'password' => 'Contraseña',
            'forgot' => '¿Olvidaste tu contraseña?',
            'submit' => 'Confirmar',
        ],
        'forgot' => [
            'label' => '¿Olvidaste tu contraseña?',
        ],
        'send_link' => [
            'label' => 'Enviar enlace para restablecer la contraseña',
        ],
        'or' => [
            'label' => 'O',
        ],
        'back_to_login' => [
            'label' => 'volver al inicio de sesión',
        ],
        'request' => [
            'title' => '¿Olvidaste tu contraseña?',
            'subtitle' => 'Escribe el email de tu cuenta y te enviaremos un enlace para elegir una nueva.',
            'email' => 'Email',
            'submit' => 'Enviar el enlace',
            'back_to_login' => 'Volver a iniciar sesión',
        ],
    ],
    'sections' => [
        'verify' => [
            'title' => 'Verifica tu dirección de correo electrónico',
        ],
    ],
    'verify' => [
        'or' => [
            'label' => 'O',
        ],
        'sign_out' => [
            'label' => 'cerrar sesión',
        ],
        'resent' => 'Te hemos enviado un nuevo enlace de confirmación.',
        'instructions' => [
            'message' => 'Antes de continuar, revisa tu correo electrónico para encontrar el enlace de verificación. Si no recibiste el correo,',
        ],
        'request_another' => [
            'label' => 'haz clic aquí para solicitar otro',
        ],
        'title' => 'Revisa tu email',
        'subtitle' => 'Te hemos enviado un enlace para confirmar tu dirección de email.',
        'resend' => '¿No ha llegado? Enviar otro',
        'logout' => 'Cerrar sesión',
    ],
    'login' => [
        'page_title' => 'Iniciar sesión',
        'title' => '¡Bienvenido de nuevo a Laravel Pizza Meetups!',
        'subtitle' => 'Inicia sesión para apuntarte a los meetups y gestionar tus reservas.',
    ],
];
