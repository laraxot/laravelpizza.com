<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Foto',
        ],
        'name' => [
            'label' => 'Nombre',
        ],
        'type' => [
            'label' => 'Rol',
        ],
        'email' => [
            'label' => 'Correo electrónico',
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
            'label' => 'Nuevo ponente',
            'tooltip' => 'Nuevo ponente',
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
