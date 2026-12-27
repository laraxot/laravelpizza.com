<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sponsor (Tables\SponsorsTable).
return [
    'fields' => [
        'logo' => [
            'label' => 'Logo',
        ],
        'name' => [
            'label' => 'Nombre',
        ],
        'level' => [
            'label' => 'Nivel',
        ],
        'order' => [
            'label' => 'Orden',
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
            'label' => 'Nuevo patrocinador',
            'tooltip' => 'Nuevo patrocinador',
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
