<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Nombre',
        ],
        'city' => [
            'label' => 'Ciudad',
        ],
        'capacity' => [
            'label' => 'Aforo',
        ],
        'events_count' => [
            'label' => 'Eventos',
        ],
        'in_use' => [
            'label' => 'Usado en eventos',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nueva sede',
            'tooltip' => 'Nueva sede',
        ],
        'edit' => [
            'label' => 'Editar',
            'tooltip' => 'Editar',
        ],
        'delete' => [
            'label' => 'Eliminar',
            'tooltip' => 'Eliminar',
        ],
        'layout' => [
            'label' => 'Cambiar vista',
            'tooltip' => 'Cambiar vista (tabla o tarjetas)',
        ],
    ],
];
