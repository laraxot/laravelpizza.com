<?php

declare(strict_types=1);

return [
    'values' => [
        'ready' => [
            'label' => 'Da riattivare',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-uturn-left',
            'description' => 'È il momento del tentativo',
        ],
        'later' => [
            'label' => 'Piu\' avanti',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Non ancora',
        ],
        'never' => [
            'label' => 'Mai',
            'color' => 'danger',
            'icon' => 'heroicon-o-no-symbol',
            'description' => 'Non va ricontattato',
        ],
        'skip' => [
            'label' => 'Non pertinente',
            'color' => 'gray',
            'icon' => 'heroicon-o-minus-circle',
            'description' => 'Non è un caso di riattivazione',
        ],
    ],
];
