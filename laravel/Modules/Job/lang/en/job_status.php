<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job Status',
        'group' => 'System',
        'icon' => 'heroicon-o-command-line',
        'sort' => 73,
    ],
    'title' => 'Queues: configuration and commands',
    'config' => [
        'connection' => 'Connection',
        'failed' => 'Failed jobs',
        'batches' => 'Batches',
        'retry_after' => 'Retry after',
        'retry_after_hint' => 'A stuck job goes back on the queue after this time',
        'driver_hints' => [
            'sync' => 'Synchronous: jobs run immediately, no worker',
            'database' => 'Database queue: needs a running worker',
            'redis' => 'Redis queue: needs a running worker',
            'sqs' => 'Amazon SQS queue: needs a running worker',
        ],
    ],
    'commands_heading' => 'Queue commands',
    'commands_description' => 'Red commands delete data and ask for confirmation. The output appears below.',
    'commands' => [
        'queue_retry_all' => 'Retry all failed jobs',
        'queue_failed' => 'List failed jobs',
        'queue_restart' => 'Restart workers after the current job',
        'worker_check' => 'Start the worker if it is not running',
        'route_list' => 'Route list',
        'queue_prune_batches' => 'Delete batches finished more than 24 hours ago',
        'queue_prune_failed' => 'Delete failed jobs older than 24 hours',
        'queue_flush' => 'Delete all failed jobs',
        'queue_clear' => 'Clear the queue',
    ],
    'confirm' => 'This command deletes data and cannot be undone. Continue?',
    'output' => 'Command output',
    'groups' => [
        'safe' => 'Maintenance',
        'danger' => 'Clean-up: these delete data',
    ],
];
