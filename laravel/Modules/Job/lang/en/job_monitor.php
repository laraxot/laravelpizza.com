<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job Monitor',
        'group' => 'System',
        'icon' => 'heroicon-o-presentation-chart-line',
        'sort' => 72,
    ],
    'title' => 'Queue monitoring',
    'stats' => [
        'waiting' => [
            'label' => 'Queued',
            'description' => ':running running',
        ],
        'failed' => [
            'label' => 'Failed jobs',
            'some' => 'Check and retry them',
            'none' => 'No errors',
        ],
        'runs' => [
            'label' => 'Runs (24 hours)',
            'description' => ':succeeded succeeded · :failed failed',
        ],
        'batches' => [
            'label' => 'Running batches',
            'description' => 'With failed jobs: :failing',
        ],
    ],
    'failed' => [
        'heading' => 'Latest failed jobs',
        'empty' => 'No failed jobs',
    ],
    'runs' => [
        'heading' => 'Latest runs',
        'empty' => 'No runs recorded',
    ],
    'columns' => [
        'job' => 'Job',
        'queue' => 'Queue',
        'error' => 'Error',
        'failed_at' => 'Failed',
        'status' => 'Result',
        'started_at' => 'Started',
        'duration' => 'Duration',
    ],
    'actions' => [
        'retry' => 'Retry',
        'retry_all' => 'Retry all',
        'view_all' => 'View all',
        'view_all_runs' => 'View all',
    ],
];
