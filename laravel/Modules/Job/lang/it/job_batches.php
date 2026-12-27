<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'Id',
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
            'label' => 'Partito il',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'progress' => [
            'label' => 'Avanzamento',
        ],
        'finished_at' => [
            'label' => 'Finito il',
        ],
        'cancelled_at' => [
            'label' => 'Annullato il',
        ],
        'failed_job_ids' => [
            'label' => 'Id dei job falliti',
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
