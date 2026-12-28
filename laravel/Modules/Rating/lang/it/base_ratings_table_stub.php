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
        'slug' => [
            'label' => 'Indirizzo (slug)',
        ],
        'rule' => [
            'label' => 'Regola',
        ],
        'is_disabled' => [
            'label' => 'Disattivato',
        ],
        'is_readonly' => [
            'label' => 'Is readonly',
        ],
        'order_column' => [
            'label' => 'Order column',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
    ],
    'actions' => [
        'edit' => [
            'label' => 'Modifica',
            'icon' => 'edit',
            'tooltip' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
            'icon' => 'delete',
            'tooltip' => 'Elimina',
        ],
    ],
];
