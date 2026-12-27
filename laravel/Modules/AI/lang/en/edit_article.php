<?php

declare(strict_types=1);

return [
    'actions' => [
        'delete' => [
            'label' => 'Delete',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
        'activeLocale' => [
            'label' => 'Language',
        ],
        'translate' => [
            'label' => 'Translate',
        ],
    ],
    'fields' => [
        'title' => [
            'label' => 'Title',
            'placeholder' => 'Enter the article title',
            'help' => 'The title should be descriptive and engaging',
        ],
        'content' => [
            'label' => 'Content',
            'placeholder' => 'Write the article content',
            'help' => 'Use the rich text editor to format the content',
        ],
        'status' => [
            'label' => 'Status',
            'placeholder' => 'Select the article status',
            'help' => 'The status decides the article visibility',
        ],
        'content_blocks' => [
            'label' => 'Content blocks',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'sidebar_blocks' => [
            'label' => 'Sidebar blocks',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'footer_blocks' => [
            'label' => 'Footer blocks',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
    ],
];
