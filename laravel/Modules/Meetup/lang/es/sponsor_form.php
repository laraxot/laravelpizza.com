<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Patrocinador',
        ],
        'contact' => [
            'heading' => 'Persona de contacto',
        ],
        'logo' => [
            'heading' => 'Logo',
        ],
        'visibility' => [
            'heading' => 'Visibilidad',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nombre',
        ],
        'description' => [
            'label' => 'Descripción',
            'helper_text' => 'Una o dos frases: quiénes son y por qué apoyan los meetups.',
        ],
        'contact_name' => [
            'label' => 'Nombre del contacto',
        ],
        'contact_email' => [
            'label' => 'Correo del contacto',
            'helper_text' => 'Visible solo para los organizadores.',
        ],
        'logo' => [
            'label' => 'Logo',
            'helper_text' => 'PNG o WebP con fondo transparente, horizontal, máximo 2 MB.',
        ],
        'level' => [
            'label' => 'Nivel',
            'helper_text' => 'Define el tamaño y el orden en la página del evento.',
            'options' => [
                'platinum' => 'Platino',
                'gold' => 'Oro',
                'silver' => 'Plata',
                'bronze' => 'Bronce',
                'community' => 'Comunidad',
            ],
        ],
        'order' => [
            'label' => 'Orden',
            'helper_text' => 'Número más bajo = se muestra antes dentro del mismo nivel.',
        ],
    ],
];
