<?php

declare(strict_types=1);

// Chat dell'assistente AI (components/ui/assistant.blade.php e resources/js/assistant.js).
return [
    'open' => 'Pregunta al asistente',
    'title' => 'Asistente Laravel Pizza',
    'subtitle' => 'Encuentra un meetup e inscríbete chateando',
    'close' => 'Cerrar el asistente',
    'welcome' => '¡Hola! Puedo buscar meetups, decirte en cuáles estás inscrito e inscribirte (siempre te pido confirmación antes).',
    'suggestions' => [
        '¿Cuáles son los próximos meetups?',
        '¿En qué eventos estoy inscrito?',
        '¿Hay meetups en Milán?',
    ],
    'input_label' => 'Escribe un mensaje al asistente',
    'placeholder' => 'Escribe una pregunta…',
    'send' => 'Enviar',
    'thinking' => 'Pensando…',
    'waiting' => 'A la espera de tu confirmación.',
    'confirm_title' => 'Confirmación necesaria',
    'confirm' => 'Confirmar',
    'cancel' => 'Cancelar',
    'approved' => 'Confirmado.',
    'refused' => 'Cancelado: no he hecho nada.',
    'error' => 'Algo ha ido mal. Inténtalo de nuevo en un momento.',
    'unavailable' => 'El asistente no está disponible en este momento.',
    'throttled' => 'Demasiados mensajes en poco tiempo: inténtalo de nuevo en un minuto.',
    'spots' => ':count plazas libres',
    'full' => 'Plazas agotadas',
    'registered' => 'Estás inscrito',
    'privacy' => 'Las respuestas las genera un modelo de IA y pueden contener errores. No escribas datos personales.',
];
