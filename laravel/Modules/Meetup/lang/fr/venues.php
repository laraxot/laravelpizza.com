<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Nom',
        ],
        'city' => [
            'label' => 'Ville',
        ],
        'capacity' => [
            'label' => 'Capacité',
        ],
        'events_count' => [
            'label' => 'Événements',
        ],
        'in_use' => [
            'label' => 'Utilisé dans des événements',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Nouveau lieu',
            'tooltip' => 'Nouveau lieu',
        ],
        'edit' => [
            'label' => 'Modifier',
            'tooltip' => 'Modifier',
        ],
        'delete' => [
            'label' => 'Supprimer',
            'tooltip' => 'Supprimer',
        ],
        'layout' => [
            'label' => 'Changer d\'affichage',
            'tooltip' => 'Changer d\'affichage (tableau ou cartes)',
        ],
    ],
];
