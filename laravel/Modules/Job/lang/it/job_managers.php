<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'Id',
        ],
        'name' => [
            'label' => 'Job',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'queue' => [
            'label' => 'Coda',
        ],
        'status' => [
            'label' => 'Esito',
        ],
        'started_at' => [
            'label' => 'Partito il',
        ],
        'finished_at' => [
            'label' => 'Finito il',
        ],
        'duration' => [
            'label' => 'Durata',
        ],
        'exception_message' => [
            'label' => 'Errore',
        ],
        'attempt' => [
            'label' => 'Tentativo',
        ],
        'progress' => [
            'label' => 'Avanzamento',
        ],
        'job_id' => [
            'label' => 'Id del job',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'layout',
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
