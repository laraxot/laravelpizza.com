<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job-Monitor',
        'group' => 'System',
        'icon' => 'heroicon-o-presentation-chart-line',
        'sort' => 72,
    ],
    'title' => 'Überwachung der Warteschlangen',
    'stats' => [
        'waiting' => [
            'label' => 'In der Warteschlange',
            'description' => ':running laufen',
        ],
        'failed' => [
            'label' => 'Fehlgeschlagene Jobs',
            'some' => 'Prüfen und erneut versuchen',
            'none' => 'Keine Fehler',
        ],
        'runs' => [
            'label' => 'Ausführungen (24 Stunden)',
            'description' => ':succeeded erfolgreich · :failed fehlgeschlagen',
        ],
        'batches' => [
            'label' => 'Laufende Batches',
            'description' => 'Mit fehlgeschlagenen Jobs: :failing',
        ],
    ],
    'failed' => [
        'heading' => 'Letzte fehlgeschlagene Jobs',
        'empty' => 'Keine fehlgeschlagenen Jobs',
    ],
    'runs' => [
        'heading' => 'Letzte Ausführungen',
        'empty' => 'Keine Ausführungen erfasst',
    ],
    'columns' => [
        'job' => 'Job',
        'queue' => 'Warteschlange',
        'error' => 'Fehler',
        'failed_at' => 'Fehlgeschlagen',
        'status' => 'Ergebnis',
        'started_at' => 'Gestartet',
        'duration' => 'Dauer',
    ],
    'actions' => [
        'retry' => 'Erneut versuchen',
        'retry_all' => 'Alle erneut versuchen',
        'view_all' => 'Alle anzeigen',
        'view_all_runs' => 'Alle anzeigen',
    ],
];
