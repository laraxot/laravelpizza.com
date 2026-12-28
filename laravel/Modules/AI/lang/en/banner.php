<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Banner',
        'plural' => 'Banners',
        'group' => [
            'name' => 'Content',
        ],
        'sort' => 28,
        'icon' => 'heroicon-o-rectangle-stack',
        'label' => 'Banner',
    ],
    'fields' => [
        'id' => 'Id',
        'title' => 'Title',
        'category' => [
            'title' => 'Matched category',
        ],
        'image' => 'Image',
        'file' => [
            'label' => 'File',
        ],
        'fileContent' => [
            'label' => 'File Content',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create',
        ],
        'import' => [
            'label' => 'Import',
        ],
    ],
];
