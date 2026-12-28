<?php

declare(strict_types=1);

return [
    'values' => [
        '' => [
            'label' => 'Sin regla',
            'color' => 'gray',
            'icon' => 'heroicon-o-minus-circle',
            'description' => 'Campo libre: sin validación de la puntuación',
        ],
        'numeric|min:0|max:4' => [
            'label' => 'De 0 a 4',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Número obligatorio entre 0 y 4',
        ],
        'numeric|min:0|max:5' => [
            'label' => 'De 0 a 5',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Número obligatorio entre 0 y 5',
        ],
        'numeric|min:0|max:6' => [
            'label' => 'De 0 a 6',
            'color' => 'info',
            'icon' => 'heroicon-o-star',
            'description' => 'Número obligatorio entre 0 y 6',
        ],
        'min:0|max:25|not_in:1,2,3' => [
            'label' => 'Cero o de 4 a 25',
            'color' => 'warning',
            'icon' => 'heroicon-o-adjustments-horizontal',
            'description' => 'Entre 0 y 25 excluyendo 1, 2 y 3: cero, o de 4 a 25',
        ],
        'nullable|numeric|min:0|max:25' => [
            'label' => 'De 0 a 25, opcional',
            'color' => 'success',
            'icon' => 'heroicon-o-check-badge',
            'description' => 'Número entre 0 y 25, o ningún valor',
        ],
    ],
];
