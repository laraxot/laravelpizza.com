<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Perfil',
        ],
        'links' => [
            'heading' => 'Enlaces',
        ],
        'photo' => [
            'heading' => 'Foto',
        ],
        'contact' => [
            'heading' => 'Contacto privado',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nombre y apellidos',
        ],
        'type' => [
            'label' => 'Rol',
            'helper_text' => 'Cómo aparece en el programa del evento.',
            'options' => [
                'speaker' => 'Ponente',
                'host' => 'Presentador',
                'moderator' => 'Moderador',
            ],
        ],
        'company' => [
            'label' => 'Empresa',
            'placeholder' => 'Dónde trabaja',
        ],
        'bio' => [
            'label' => 'Biografía',
            'helper_text' => 'Dos o tres líneas sobre quién es y de qué habla (máx. 2.000 caracteres).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Solo el nombre de usuario.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Solo el nombre de usuario, sin @.',
        ],
        'photo' => [
            'label' => 'Foto',
            'helper_text' => 'JPG, PNG o WebP, máximo 2 MB. Mejor cuadrada: se recorta en un círculo.',
        ],
        'email' => [
            'label' => 'Correo electrónico',
            'helper_text' => 'Visible solo para los organizadores.',
        ],
    ],
];
