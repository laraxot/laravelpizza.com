<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Category',
        'plural' => 'Categories',
        'group' => [
            'name' => 'Content',
        ],
        'sort' => 21,
        'icon' => 'heroicon-o-tag',
        'label' => 'Categoria',
    ],
    'show' => [
        'title' => 'Articoli della categoria ',
    ],
    'fields' => [
        'icon' => [
            'label' => 'Icona',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'image' => [
            'label' => 'Immagine',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'description' => [
            'label' => 'Descrizione',
            'description' => '',
            'helper_text' => '',
            'placeholder' => '',
        ],
        'parent_id' => [
            'label' => 'Voce superiore',
            'description' => '',
            'placeholder' => '',
            'helper_text' => '',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'title' => [
            'label' => 'Titolo',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'parent' => [
            'title' => [
                'label' => 'parent.title',
            ],
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea',
        ],
        'activeLocale' => [
            'label' => 'Lingua',
        ],
    ],
];
