<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'connection' => [
            'label' => 'Connessione',
        ],
        'queue' => [
            'label' => 'Coda',
        ],
        'failed_at' => [
            'label' => 'Fallito il',
        ],
        'uuid' => [
            'label' => 'UUID',
        ],
        'payload' => [
            'label' => 'Payload',
        ],
        'exception' => [
            'label' => 'Errore',
        ],
        'job' => [
            'label' => 'Job',
        ],
    ],
    'actions' => [
        'retry_all' => [
            'label' => 'Riprova tutti',
        ],
        'delete_all' => [
            'label' => 'Elimina tutti',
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
        'retry' => [
            'label' => 'Riprova',
        ],
    ],
    'messages' => [
        'retried' => 'Job rimesso in coda.',
        'retried_all' => 'Tutti i job falliti sono stati rimessi in coda.',
        'deleted_all' => 'Tutti i job falliti sono stati eliminati.',
    ],
];
