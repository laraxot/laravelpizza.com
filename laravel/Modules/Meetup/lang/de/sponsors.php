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
            'label' => 'Stufe',
        ],
        'order' => [
            'label' => 'Reihenfolge',
        ],
        'events_count' => [
            'label' => 'Events',
        ],
        'in_use' => [
            'label' => 'In Events verwendet',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Neuer Sponsor',
            'tooltip' => 'Neuer Sponsor',
        ],
        'edit' => [
            'label' => 'Bearbeiten',
            'tooltip' => 'Bearbeiten',
        ],
        'delete' => [
            'label' => 'Löschen',
            'tooltip' => 'Löschen',
        ],
        'layout' => [
            'label' => 'Ansicht wechseln',
            'tooltip' => 'Ansicht wechseln (Tabelle oder Karten)',
        ],
    ],
];
