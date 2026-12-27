<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Photo',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'type' => [
            'label' => 'Role',
        ],
        'email' => [
            'label' => 'Email',
        ],
        'events_count' => [
            'label' => 'Events',
        ],
        'in_use' => [
            'label' => 'Used in events',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'New speaker',
            'tooltip' => 'New speaker',
        ],
        'edit' => [
            'label' => 'Edit',
            'tooltip' => 'Edit',
        ],
        'delete' => [
            'label' => 'Delete',
            'tooltip' => 'Delete',
        ],
        'layout' => [
            'label' => 'Switch view',
            'tooltip' => 'Switch view (table or cards)',
        ],
    ],
];
