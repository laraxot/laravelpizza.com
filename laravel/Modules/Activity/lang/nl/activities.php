<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Geschiedenis',
    'title' => 'Geschiedenis :record',
    'default_datetime_format' => 'Y-m-d, H:i:s',
    'table' => [
        'field' => 'Veld',
        'old' => 'Oud',
        'new' => 'Nieuw',
        'restore' => 'Herstellen',
    ],
    'events' => [
        'updated' => 'Bewerkt',
        'created' => 'Aangemaakt',
        'deleted' => 'Verwijderd',
        'restored' => 'Hersteld',
        'restore_successful' => 'Succesvol hersteld',
        'restore_failed' => 'Herstellen mislukt',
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
            'label' => 'Batch',
        ],
        'causer' => [
            'label' => 'Uitgevoerd door',
        ],
        'causer_id' => [
            'label' => 'ID uitvoerder',
        ],
        'causer_type' => [
            'label' => 'Type uitvoerder',
        ],
        'description' => [
            'label' => 'Beschrijving',
        ],
        'event' => [
            'label' => 'Gebeurtenis',
        ],
        'log_name' => [
            'label' => 'Logboek',
        ],
        'properties' => [
            'label' => 'Gelogde waarden',
        ],
        'subject' => [
            'label' => 'Record',
        ],
        'subject_id' => [
            'label' => 'Record-ID',
        ],
        'subject_type' => [
            'label' => 'Recordtype',
        ],
    ],
];
