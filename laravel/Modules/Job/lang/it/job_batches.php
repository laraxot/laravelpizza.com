<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'total_jobs' => [
            'label' => 'Job totali',
        ],
        'pending_jobs' => [
            'label' => 'In attesa',
        ],
        'failed_jobs' => [
            'label' => 'Falliti',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
    ],
    'actions' => [
        'prune_batches' => [
            'label' => 'prune_batches',
        ],
        'view' => [
            'label' => 'view',
        ],
        'edit' => [
            'label' => 'edit',
        ],
        'delete' => [
            'label' => 'delete',
        ],
    ],
];
