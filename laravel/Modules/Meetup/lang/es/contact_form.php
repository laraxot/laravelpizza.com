<?php

declare(strict_types=1);

// Modulo Contatti (Http/Livewire/ContactForm) e mail agli organizzatori.
return [
    'fields' => [
        'name' => 'Nombre',
        'email' => 'Correo electrónico',
        'message' => 'Mensaje',
        'privacy' => 'consentimiento de privacidad',
    ],
    'privacy_html' => 'He leído la <a href=":url" class="underline text-red-700 dark:text-red-400" target="_blank" rel="noopener">política de privacidad</a> y acepto que mis datos se usen solo para responderme.',
    'submit' => 'Enviar el mensaje',
    'throttle' => 'Demasiados envíos seguidos: inténtalo de nuevo en :minutes minutos.',
    'sent' => [
        'title' => 'Mensaje enviado, ¡gracias!',
        'body' => 'Te responderemos al correo que has indicado.',
    ],
    'mail' => [
        'subject' => 'Nuevo mensaje desde el sitio: :name',
        'from' => 'De: :name <:email>',
        'language' => 'Idioma del sitio: :locale',
    ],
];
