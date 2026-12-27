<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sponsor (Tables\SponsorsTable).
return [
    'fields' => [
        'logo' => [
            'label' => 'Logo',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'level' => [
            'label' => 'Tier',
        ],
        'order' => [
            'label' => 'Order',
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
            'label' => 'New sponsor',
            'tooltip' => 'New sponsor',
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
