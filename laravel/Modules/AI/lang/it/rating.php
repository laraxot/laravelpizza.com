<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'title' => [
            'label' => 'Titolo',
        ],
        'pivot' => [
            'user' => [
                'name' => [
                    'label' => 'pivot.user.name',
                ],
            ],
        ],
        'value' => [
            'label' => 'Valore',
        ],
        'is_winner' => [
            'label' => 'Vincente',
        ],
        'reward' => [
            'label' => 'Premio',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'create' => [
            'label' => 'Crea',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
        'openFilters' => [
            'label' => 'Filtri',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
        ],
        'resetFilters' => [
            'label' => 'Azzera filtri',
        ],
        'reorderRecords' => [
            'label' => 'Riordina',
        ],
        'toggleColumns' => [
            'label' => 'ToggleColumns',
        ],
    ],
];
