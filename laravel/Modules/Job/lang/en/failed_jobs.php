<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'connection' => [
            'label' => 'Connection',
        ],
        'queue' => [
            'label' => 'Queue',
        ],
        'failed_at' => [
            'label' => 'Failed at',
        ],
        'exception' => [
            'label' => 'Error',
        ],
        'job' => [
            'label' => 'Job',
        ],
        'payload' => [
            'label' => 'Payload',
        ],
        'uuid' => [
            'label' => 'UUID',
        ],
    ],
    'messages' => [
        'retried' => 'Job pushed back onto the queue.',
        'retried_all' => 'All failed jobs have been pushed back onto the queue.',
        'deleted_all' => 'All failed jobs have been removed.',
    ],
    'actions' => [
        'retry' => [
            'label' => 'Retry',
        ],
        'retry_all' => [
            'label' => 'Retry all',
        ],
        'delete_all' => [
            'label' => 'Delete all',
        ],
    ],
];
