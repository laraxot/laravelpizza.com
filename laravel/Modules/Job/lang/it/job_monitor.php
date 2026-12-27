<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job Monitor',
        'group' => 'Sistema',
        'icon' => 'heroicon-o-presentation-chart-line',
        'sort' => 72,
    ],
    'title' => 'Monitoraggio delle code',
    'stats' => [
        'waiting' => [
            'label' => 'In coda',
            'description' => ':running in esecuzione',
        ],
        'failed' => [
            'label' => 'Job falliti',
            'some' => 'Da controllare e riprovare',
            'none' => 'Nessun errore',
        ],
        'runs' => [
            'label' => 'Esecuzioni (24 ore)',
            'description' => ':succeeded riuscite · :failed fallite',
        ],
        'batches' => [
            'label' => 'Lotti in corso',
            'description' => 'Con job falliti: :failing',
        ],
    ],
    'failed' => [
        'heading' => 'Ultimi job falliti',
        'empty' => 'Nessun job fallito',
    ],
    'runs' => [
        'heading' => 'Ultime esecuzioni',
        'empty' => 'Nessuna esecuzione registrata',
    ],
    'columns' => [
        'job' => 'Job',
        'queue' => 'Coda',
        'error' => 'Errore',
        'failed_at' => 'Fallito',
        'status' => 'Esito',
        'started_at' => 'Partito',
        'duration' => 'Durata',
    ],
    'actions' => [
        'retry' => 'Riprova',
        'retry_all' => 'Riprova tutti',
        'view_all' => 'Vedi tutti',
        'view_all_runs' => 'Vedi tutte',
    ],
];
