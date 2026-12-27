<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sede',
        ],
        'address' => [
            'heading' => 'Dirección',
        ],
        'map' => [
            'heading' => 'Mapa',
            'description' => 'Coordenadas para el mapa y los buscadores: ambas o ninguna.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nombre',
            'helper_text' => 'El nombre del local o de la sala.',
        ],
        'capacity' => [
            'label' => 'Aforo',
            'helper_text' => 'Número máximo de personas.',
        ],
        'phone' => [
            'label' => 'Teléfono',
        ],
        'description' => [
            'label' => 'Cómo llegar',
            'helper_text' => 'Planta, portero automático, aparcamiento, transporte público…',
        ],
        'address' => [
            'label' => 'Calle y número',
            'placeholder' => 'Calle Mayor 1',
        ],
        'city' => [
            'label' => 'Ciudad',
        ],
        'country' => [
            'label' => 'País',
        ],
        'latitude' => [
            'label' => 'Latitud',
            'helper_text' => 'En Google Maps: clic derecho en el punto y luego clic en las coordenadas.',
        ],
        'longitude' => [
            'label' => 'Longitud',
            'helper_text' => 'P. ej. 9.1900',
        ],
    ],
];
