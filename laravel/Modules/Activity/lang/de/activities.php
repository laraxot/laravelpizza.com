<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Historie',
    'title' => 'Historie :record',
    'default_datetime_format' => 'd.m.Y, H:i:s \\U\\h\\r',
    'table' => [
        'field' => 'Feld',
        'old' => 'Alt',
        'new' => 'Neu',
        'restore' => 'Wiederherstellen',
    ],
    'events' => [
        'updated' => 'Aktualisiert',
        'created' => 'Erstellt',
        'deleted' => 'Gelöscht',
        'restored' => 'Wiederhergestellt',
        'restore_successful' => 'Erfolgreich wiederhergestellt',
        'restore_failed' => 'Wiederherstellung fehlgeschlagen',
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'batch_uuid' => [
            'label' => 'Stapel',
        ],
        'causer' => [
            'label' => 'Ausgeführt von',
        ],
        'causer_id' => [
            'label' => 'Ausführender (ID)',
        ],
        'causer_type' => [
            'label' => 'Ausführender (Typ)',
        ],
        'description' => [
            'label' => 'Beschreibung',
        ],
        'event' => [
            'label' => 'Ereignis',
        ],
        'log_name' => [
            'label' => 'Protokoll',
        ],
        'properties' => [
            'label' => 'Protokollierte Werte',
        ],
        'subject' => [
            'label' => 'Datensatz',
        ],
        'subject_id' => [
            'label' => 'Datensatz-ID',
        ],
        'subject_type' => [
            'label' => 'Datensatztyp',
        ],
    ],
];
