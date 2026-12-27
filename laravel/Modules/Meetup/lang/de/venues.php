<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'city' => [
            'label' => 'Stadt',
        ],
        'capacity' => [
            'label' => 'Kapazität',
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
            'label' => 'Neuer Ort',
            'tooltip' => 'Neuer Ort',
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
