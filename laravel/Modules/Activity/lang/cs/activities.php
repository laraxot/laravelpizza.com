<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Log',
    'title' => 'Log entity ":record"',
    'default_datetime_format' => 'j.n.Y H:i:s',
    'table' => [
        'field' => 'Pole',
        'old' => 'Původní',
        'new' => 'Nové',
        'restore' => 'Obnovit',
    ],
    'events' => [
        'updated' => 'Upraveno',
        'created' => 'Vytvořeno',
        'deleted' => 'Smazáno',
        'restored' => 'Obnoveno',
        'restore_successful' => 'Úspěšně obnoveno',
        'restore_failed' => 'Obnovení selhalo',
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
            'label' => 'Dávka',
        ],
        'causer' => [
            'label' => 'Provedl',
        ],
        'causer_id' => [
            'label' => 'ID provádějícího',
        ],
        'causer_type' => [
            'label' => 'Typ provádějícího',
        ],
        'description' => [
            'label' => 'Popis',
        ],
        'event' => [
            'label' => 'Událost',
        ],
        'log_name' => [
            'label' => 'Protokol',
        ],
        'properties' => [
            'label' => 'Zaznamenané hodnoty',
        ],
        'subject' => [
            'label' => 'Záznam',
        ],
        'subject_id' => [
            'label' => 'ID záznamu',
        ],
        'subject_type' => [
            'label' => 'Typ záznamu',
        ],
    ],
];
