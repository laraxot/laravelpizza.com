<?php

declare(strict_types=1);

return [
    'values' => [
        '' => [
            'label' => 'No rule',
            'color' => 'gray',
            'icon' => 'heroicon-o-minus-circle',
            'description' => 'Free field: no validation on the score',
        ],
        'numeric|min:0|max:4' => [
            'label' => 'From 0 to 4',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Required number between 0 and 4',
        ],
        'numeric|min:0|max:5' => [
            'label' => 'From 0 to 5',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Required number between 0 and 5',
        ],
        'numeric|min:0|max:6' => [
            'label' => 'From 0 to 6',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Required number between 0 and 6',
        ],
        'min:0|max:25|not_in:1,2,3' => [
            'label' => 'Either zero or from 4 to 25',
            'color' => 'warning',
            'icon' => 'heroicon-o-adjustments-horizontal',
            'description' => 'Value from 0 to 25 excluding 1, 2 and 3: in practice zero or from 4 to 25',
        ],
        'nullable|numeric|min:0|max:25' => [
            'label' => 'From 0 to 25, optional',
            'color' => 'success',
            'icon' => 'heroicon-o-check-badge',
            'description' => 'Number between 0 and 25, or no value',
        ],
    ],
];
