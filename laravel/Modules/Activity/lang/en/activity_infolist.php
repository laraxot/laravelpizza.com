<?php

declare(strict_types=1);

return [
    'fields' => [
        'description' => [
            'label' => 'Description',
        ],
        'event' => [
            'label' => 'Event',
        ],
        'log_name' => [
            'label' => 'Log',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'subject_type' => [
            'label' => 'Record type',
        ],
        'subject_id' => [
            'label' => 'Record ID',
        ],
        'causer_type' => [
            'label' => 'Done by (type)',
        ],
        'causer_id' => [
            'label' => 'Done by (ID)',
        ],
        'batch_uuid' => [
            'label' => 'Batch',
        ],
        'properties' => [
            'label' => 'Logged values',
        ],
    ],
    'sections' => [
        'event_section' => [
            'heading' => 'Event',
        ],
        'subject_section' => [
            'heading' => 'Record and author',
        ],
    ],
];
