<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sponsor (Tables\SponsorsTable).
return [
    'fields' => [
        'logo' => [
            'label' => 'Logo',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'level' => [
            'label' => 'Livello',
        ],
        'order' => [
            'label' => 'Ordine',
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
            'label' => 'Nuovo sponsor',
            'tooltip' => 'Nuovo sponsor',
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
