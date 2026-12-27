<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella sponsor (Tables\SponsorsTable).
return [
    'fields' => [
        'logo' => [
            'label' => 'Логотип',
        ],
        'name' => [
            'label' => 'Название',
        ],
        'level' => [
            'label' => 'Уровень',
        ],
        'order' => [
            'label' => 'Порядок',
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
            'label' => 'Новый спонсор',
            'tooltip' => 'Новый спонсор',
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
