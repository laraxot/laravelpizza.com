<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'city' => [
            'label' => 'City',
        ],
        'capacity' => [
            'label' => 'Capacity',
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
            'label' => 'New venue',
            'tooltip' => 'New venue',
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
