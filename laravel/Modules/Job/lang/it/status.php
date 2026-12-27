<?php

declare(strict_types=1);

return [
    'fields' => [
        'active' => [
            'label' => 'active',
            'placeholder' => 'active',
            'helper_text' => 'active',
            'description' => 'active',
        ],
        'inactive' => [
            'label' => 'inactive',
            'placeholder' => 'inactive',
            'helper_text' => 'inactive',
            'description' => 'inactive',
        ],
        'trashed' => [
            'label' => 'trashed',
            'placeholder' => 'trashed',
            'helper_text' => 'trashed',
            'description' => 'trashed',
        ],
        1 => [
            'label' => '1',
            'placeholder' => '1',
            'helper_text' => '1',
            'description' => '1',
        ],
    ],
    'values' => [
        'active' => [
            'label' => 'Attivo',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
        ],
        1 => [
            'label' => 'Attivo',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
        ],
        'inactive' => [
            'label' => 'Inattivo',
            'color' => 'gray',
            'icon' => 'heroicon-o-pause-circle',
        ],
        'trashed' => [
            'label' => 'Nel cestino',
            'color' => 'danger',
            'icon' => 'heroicon-o-trash',
        ],
    ],
];
