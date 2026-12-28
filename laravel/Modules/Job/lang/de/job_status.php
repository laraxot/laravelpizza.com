<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job-Status',
        'group' => 'System',
        'icon' => 'heroicon-o-command-line',
        'sort' => 73,
    ],
    'title' => 'Warteschlangen: Konfiguration und Befehle',
    'config' => [
        'connection' => 'Verbindung',
        'failed' => 'Fehlgeschlagene Jobs',
        'batches' => 'Batches',
        'retry_after' => 'Erneut nach',
        'retry_after_hint' => 'Ein hängender Job kommt nach dieser Zeit zurück in die Warteschlange',
        'driver_hints' => [
            'sync' => 'Synchron: Jobs laufen sofort, kein Worker',
            'database' => 'Datenbank-Warteschlange: braucht einen laufenden Worker',
            'redis' => 'Redis-Warteschlange: braucht einen laufenden Worker',
            'sqs' => 'Amazon-SQS-Warteschlange: braucht einen laufenden Worker',
        ],
    ],
    'commands_heading' => 'Warteschlangen-Befehle',
    'commands_description' => 'Rote Befehle löschen Daten und fragen nach Bestätigung. Die Ausgabe erscheint unten.',
    'commands' => [
        'queue_retry_all' => 'Alle fehlgeschlagenen Jobs erneut versuchen',
        'queue_failed' => 'Fehlgeschlagene Jobs auflisten',
        'queue_restart' => 'Worker nach dem aktuellen Job neu starten',
        'worker_check' => 'Worker starten, falls er nicht läuft',
        'route_list' => 'Routenliste',
        'queue_prune_batches' => 'Batches löschen, die vor mehr als 24 Stunden beendet wurden',
        'queue_prune_failed' => 'Fehlgeschlagene Jobs älter als 24 Stunden löschen',
        'queue_flush' => 'Alle fehlgeschlagenen Jobs löschen',
        'queue_clear' => 'Warteschlange leeren',
    ],
    'confirm' => 'Dieser Befehl löscht Daten und kann nicht rückgängig gemacht werden. Fortfahren?',
    'output' => 'Ausgabe des Befehls',
    'groups' => [
        'safe' => 'Wartung',
        'danger' => 'Bereinigung: löschen Daten',
    ],
];
