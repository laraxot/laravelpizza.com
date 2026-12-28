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
        'id' => [
            'label' => 'Id',
        ],
        'title' => [
            'label' => 'Titolo',
        ],
        'category' => [
            'title' => [
                'label' => 'Categoria abbinata',
            ],
        ],
        'image' => [
            'label' => 'Immagine',
        ],
        'file' => [
            'label' => 'File',
        ],
        'fileContent' => [
            'label' => 'FileContent',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea',
        ],
        'import' => [
            'label' => 'Importa',
        ],
    ],
];
