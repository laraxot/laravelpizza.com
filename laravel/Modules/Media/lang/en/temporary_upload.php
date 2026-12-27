<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Temporary upload',
        'group' => 'Temporary upload',
        'icon' => 'Temporary upload',
        'sort' => '96',
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'model' => [
        'label' => 'temporary upload',
        'plural' => 'Temporary uploads',
        'create' => 'New upload',
    ],
    'fields' => [
        'file_name' => [
            'label' => 'File',
        ],
        'file_size' => [
            'label' => 'Size',
        ],
        'status' => [
            'label' => 'Status',
        ],
        'created_at' => [
            'label' => 'Uploaded at',
        ],
        'mime_type' => [
            'label' => 'Type',
        ],
        'session_id' => [
            'label' => 'Session',
        ],
        'user_id' => [
            'label' => 'User',
        ],
        'id' => [
            'label' => 'Id',
        ],
    ],
    'status_values' => [
        'uploading' => 'Uploading',
        'completed' => 'Completed',
        'failed' => 'Failed',
    ],
    'empty_state' => [
        'heading' => 'No temporary uploads',
        'description' => 'They appear when someone uploads a file from a form and disappear when the file is saved or expires.',
    ],
];
