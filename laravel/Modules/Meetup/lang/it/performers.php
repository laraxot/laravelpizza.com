<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Foto',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'type' => [
            'label' => 'Ruolo',
        ],
        'email' => [
            'label' => 'Email',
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
            'label' => 'Nuovo relatore',
            'tooltip' => 'Nuovo relatore',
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
