<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Photo',
        ],
        'name' => [
            'label' => 'Nom',
        ],
        'type' => [
            'label' => 'Rôle',
        ],
        'email' => [
            'label' => 'E-mail',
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
            'label' => 'Nouvel intervenant',
            'tooltip' => 'Nouvel intervenant',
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
