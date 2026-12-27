<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'History',
    'title' => 'History :record',
    'default_datetime_format' => 'Y-m-d, H:i:s',
    'table' => [
        'field' => 'Field',
        'old' => 'Old',
        'new' => 'New',
        'restore' => 'Restore',
    ],
    'events' => [
        'updated' => 'Updated',
        'created' => 'Created',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'restore_successful' => 'Restored successfully',
        'restore_failed' => 'Restore failed',
    ],
    'modified' => 'Modified',
    'fields_modified' => ':count field modified|:count fields modified',
    'anonymous' => 'Anonymous User',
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
            'label' => 'Done by',
        ],
        'causer_id' => [
            'label' => 'Done by (ID)',
        ],
        'causer_type' => [
            'label' => 'Done by (type)',
        ],
        'description' => [
            'label' => 'Description',
        ],
        'event' => [
            'label' => 'Event',
        ],
        'log_name' => [
            'label' => 'Log',
        ],
        'properties' => [
            'label' => 'Logged values',
        ],
        'subject' => [
            'label' => 'Record',
        ],
        'subject_id' => [
            'label' => 'Record ID',
        ],
        'subject_type' => [
            'label' => 'Record type',
        ],
    ],
];
