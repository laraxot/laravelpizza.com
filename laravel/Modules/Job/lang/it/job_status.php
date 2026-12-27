<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Job Status',
        'group' => 'Sistema',
        'icon' => 'heroicon-o-command-line',
        'sort' => 73,
    ],
    'title' => 'Code: configurazione e comandi',
    'config' => [
        'connection' => 'Connessione',
        'failed' => 'Job falliti',
        'batches' => 'Lotti',
        'retry_after' => 'Riprova dopo',
        'retry_after_hint' => 'Un job bloccato torna in coda dopo questo tempo',
        'driver_hints' => [
            'sync' => 'Sincrona: i job girano subito, nessun worker',
            'database' => 'Coda nel database: serve un worker attivo',
            'redis' => 'Coda su Redis: serve un worker attivo',
            'sqs' => 'Coda su Amazon SQS: serve un worker attivo',
        ],
    ],
    'commands_heading' => 'Comandi delle code',
    'commands_description' => 'I comandi rossi cancellano dati e chiedono conferma. Il risultato compare qui sotto.',
    'commands' => [
        'queue_retry_all' => 'Riprova tutti i job falliti',
        'queue_failed' => 'Elenca i job falliti',
        'queue_restart' => 'Riavvia i worker dopo il job in corso',
        'worker_check' => 'Avvia il worker se non è attivo',
        'route_list' => 'Elenco delle rotte',
        'queue_prune_batches' => 'Elimina i lotti finiti da più di 24 ore',
        'queue_prune_failed' => 'Elimina i job falliti più vecchi di 24 ore',
        'queue_flush' => 'Elimina tutti i job falliti',
        'queue_clear' => 'Svuota la coda',
    ],
    'confirm' => 'Il comando cancella dati e non si può annullare. Continuare?',
    'output' => 'Risultato del comando',
    'groups' => [
        'safe' => 'Manutenzione',
        'danger' => 'Pulizia: cancellano dati',
    ],
];
