<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'command' => [
            'label' => 'Comando',
        ],
        'expression' => [
            'label' => 'Pianificazione (cron)',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'without_overlapping' => [
            'label' => 'Senza sovrapposizioni',
        ],
        'environments' => [
            'label' => 'Ambienti',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'layout',
        ],
        'edit' => [
            'label' => 'edit',
        ],
        'restore' => [
            'label' => 'restore',
        ],
        'delete' => [
            'label' => 'delete',
        ],
        'forceDelete' => [
            'label' => 'forceDelete',
        ],
        'view' => [
            'label' => 'view',
        ],
    ],
];
