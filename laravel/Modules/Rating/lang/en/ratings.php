<?php

declare(strict_types=1);

return [
    'state' => [
        'not_rated' => 'not rated (:count criteria)',
        'rated' => ':count criteria · total :total',
    ],
    'fields' => [
        'ratings' => [
            'label' => 'Rating',
        ],
        'ratings_state' => [
            'label' => 'Rating status',
        ],
        'ratings_count' => [
            'label' => 'Criteria',
        ],
        'ratings_sum_value' => [
            'label' => 'Total score',
        ],
        'has_rating_values' => [
            'label' => 'Rating entered',
            'placeholder' => 'All',
            'true' => 'Rated only',
            'false' => 'Not rated only',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'title' => [
            'label' => 'Title',
        ],
        'slug' => [
            'label' => 'Address (slug)',
        ],
        'rule' => [
            'label' => 'Rule',
        ],
        'is_disabled' => [
            'label' => 'Disabled',
        ],
        'is_readonly' => [
            'label' => 'Read only',
        ],
        'order_column' => [
            'label' => 'Order',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'updated_at' => [
            'label' => 'Updated on',
        ],
    ],
    'actions' => [
        'delete' => [
            'label' => 'Delete',
            'icon' => 'delete',
            'tooltip' => '',
        ],
        'view' => [
            'label' => 'View',
            'icon' => 'view',
            'tooltip' => '',
        ],
        'edit' => [
            'label' => 'Edit',
            'icon' => 'edit',
            'tooltip' => '',
        ],
        'layout' => [
            'tooltip' => '',
            'icon' => 'layout',
        ],
    ],
];
