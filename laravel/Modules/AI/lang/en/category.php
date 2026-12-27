<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Category',
        'plural' => 'Categories',
        'group' => [
            'name' => 'Contents',
        ],
        'sort' => 21,
        'icon' => 'heroicon-o-tag',
        'label' => 'Category',
    ],
    'show' => [
        'title' => 'Articles of category ',
    ],
    'actions' => [
        'create' => [
            'label' => 'Create',
        ],
        'activeLocale' => [
            'label' => 'Language',
        ],
    ],
    'fields' => [
        'icon' => [
            'label' => 'Icon',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'image' => [
            'label' => 'Image',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'description' => [
            'label' => 'Description',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'parent_id' => [
            'label' => 'Parent',
            'description' => '',
            'placeholder' => '',
            'helper_text' => '',
        ],
        'slug' => [
            'label' => 'Slug',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'title' => [
            'label' => 'Title',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'parent' => [
            'title' => [
                'label' => 'Parent',
            ],
        ],
    ],
];
