<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Foto',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'type' => [
            'label' => 'Rolle',
        ],
        'email' => [
            'label' => 'E-Mail',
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
            'label' => 'Neuer Referent',
            'tooltip' => 'Neuer Referent',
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
