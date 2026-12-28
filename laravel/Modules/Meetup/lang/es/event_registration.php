<?php

declare(strict_types=1);

return [
    'actions' => [
        'register' => 'Reserva tu plaza',
        'login_to_register' => 'Inicia sesión para inscribirte',
        'unregister' => 'Cancelar la inscripción',
        'loading' => 'Un momento…',
    ],
    'state' => [
        'registered' => 'Estás inscrito en este evento.',
        'full' => 'Plazas agotadas: el evento ha alcanzado el aforo máximo.',
        'spots_left' => '{0} No quedan plazas|{1} Queda :count plaza|[2,*] Quedan :count plazas',
    ],
    'messages' => [
        'registered_new_account' => '¡Cuenta creada e inscripción confirmada! Te hemos enviado el resumen y el enlace para verificar tu correo.',
        'registered' => '¡Inscripción confirmada! Te hemos enviado un correo con el resumen.',
        'unregistered' => 'Inscripción cancelada.',
        'full' => 'Lo sentimos, el evento está completo.',
        'already_registered' => 'Ya estás inscrito en este evento.',
        'not_registered' => 'No estás inscrito en este evento.',
        'started' => 'El evento ya ha empezado: las inscripciones están cerradas.',
        'closed' => 'Las inscripciones para este evento no están abiertas.',
    ],
    'signup' => [
        'intro' => 'Basta con correo y contraseña: si no tienes cuenta, la creamos ahora.',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'password_hint' => 'Para una cuenta nueva: al menos :min caracteres, con mayúsculas, minúsculas, un número y un símbolo.',
        'consents' => 'Acepto la :privacy y los :terms.',
        'privacy' => 'política de privacidad',
        'terms' => 'términos del servicio',
        'consents_required' => 'Para crear la cuenta debes aceptar la política de privacidad y los términos.',
        'email_taken' => 'Este correo ya tiene una cuenta y la contraseña no coincide. Inténtalo de nuevo o inicia sesión.',
        'have_account' => '¿Ya tienes una cuenta?',
        'login' => 'Inicia sesión',
        'throttle' => 'Demasiados intentos. Inténtalo de nuevo en :seconds segundos.',
    ],
    'mail' => [
        'subject' => 'Inscripción confirmada: :title',
        'greeting' => '¡Hola!',
        'intro' => 'Tu inscripción en ":title" está confirmada.',
        'date' => 'Cuándo: :date',
        'venue' => 'Dónde: :venue',
        'action' => 'Ver el evento',
    ],
    'reminder' => [
        'subject' => 'Mañana: :title',
        'intro' => 'Te recordamos que mañana es ":title". ¡Te esperamos!',
        'cant_come' => '¿Ya no puedes venir? Cancela la inscripción en la página del evento: la plaza será para otra persona.',
    ],
    'add_to_calendar' => 'Añadir al calendario',
];
