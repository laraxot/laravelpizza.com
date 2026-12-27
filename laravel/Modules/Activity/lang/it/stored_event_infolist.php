<?php

declare(strict_types=1);

return [
    'fields' => [
        'event_class' => [
            'label' => 'Evento',
        ],
        'aggregate_uuid' => [
            'label' => 'Aggregato',
        ],
        'aggregate_version' => [
            'label' => 'Versione aggregato',
        ],
        'event_version' => [
            'label' => 'Versione evento',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'event_properties' => [
            'label' => 'Dati dell\'evento',
        ],
        'meta_data' => [
            'label' => 'Metadati',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Evento',
        ],
    ],
];
