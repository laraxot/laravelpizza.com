<?php

declare(strict_types=1);

return [
    'fields' => [
        'event_class' => [
            'label' => 'Event',
        ],
        'aggregate_uuid' => [
            'label' => 'Aggregate',
        ],
        'aggregate_version' => [
            'label' => 'Aggregate version',
        ],
        'event_version' => [
            'label' => 'Event version',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'event_properties' => [
            'label' => 'Event data',
        ],
        'meta_data' => [
            'label' => 'Metadata',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Event',
        ],
    ],
];
