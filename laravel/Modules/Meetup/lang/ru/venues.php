<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sedi (Tables\VenuesTable).
return [
    'fields' => [
        'name' => [
            'label' => 'Название',
        ],
        'city' => [
            'label' => 'Город',
        ],
        'capacity' => [
            'label' => 'Вместимость',
        ],
        'events_count' => [
            'label' => 'События',
        ],
        'in_use' => [
            'label' => 'Используется в событиях',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Новая площадка',
            'tooltip' => 'Новая площадка',
        ],
        'edit' => [
            'label' => 'Редактировать',
            'tooltip' => 'Редактировать',
        ],
        'delete' => [
            'label' => 'Удалить',
            'tooltip' => 'Удалить',
        ],
        'layout' => [
            'label' => 'Сменить вид',
            'tooltip' => 'Сменить вид (таблица или карточки)',
        ],
    ],
];
