<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'city' => [
            'label' => 'Città',
        ],
        'capacity' => [
            'label' => 'Capienza',
        ],
        'events_count' => [
            'label' => 'Eventi',
        ],
        'in_use' => [
            'label' => 'Usato in eventi',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nuova sede',
            'tooltip' => 'Nuova sede',
        ],
        'edit' => [
            'label' => 'Modifica',
            'tooltip' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
            'tooltip' => 'Elimina',
        ],
        'layout' => [
            'label' => 'Cambia vista',
            'tooltip' => 'Cambia vista (tabella o schede)',
        ],
    ],
];
