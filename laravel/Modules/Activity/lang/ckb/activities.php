<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'نرخی پێشوو',
    'title' => 'نرخەکانی پێشووی :record',
    'default_datetime_format' => 'Y-m-d, H:i:s',
    'table' => [
        'field' => 'خانە',
        'old' => 'کۆن',
        'new' => 'نوێ',
    ],
    'events' => [
        'updated' => 'نوێکراوەتەوە',
        'Created' => 'دروستکراوە',
        'deleted' => 'سڕایەوە',
        'restored' => 'گەڕاندنەوە',
        'restore_successful' => 'بە سەرکەوتوویی گەڕێنرایەوە',
        'restore_failed' => 'گەڕاندنەوە شکستی هێنا',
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
            'label' => 'کۆمەڵە',
        ],
        'causer' => [
            'label' => 'ئەنجامدەر',
        ],
        'causer_id' => [
            'label' => 'ناسنامەی ئەنجامدەر',
        ],
        'causer_type' => [
            'label' => 'جۆری ئەنجامدەر',
        ],
        'description' => [
            'label' => 'وەسف',
        ],
        'event' => [
            'label' => 'ڕووداو',
        ],
        'log_name' => [
            'label' => 'تۆمارگە',
        ],
        'properties' => [
            'label' => 'بەهای تۆمارکراو',
        ],
        'subject' => [
            'label' => 'تۆمار',
        ],
        'subject_id' => [
            'label' => 'ناسنامەی تۆمار',
        ],
        'subject_type' => [
            'label' => 'جۆری تۆمار',
        ],
    ],
];
