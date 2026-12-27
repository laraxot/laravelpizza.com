<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sponsor (Tables\SponsorsTable).
return [
    'fields' => [
        'logo' => [
            'label' => 'Logo',
        ],
        'name' => [
            'label' => 'Nom',
        ],
        'level' => [
            'label' => 'Niveau',
        ],
        'order' => [
            'label' => 'Ordre',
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
            'label' => 'Nouveau sponsor',
            'tooltip' => 'Nouveau sponsor',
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
