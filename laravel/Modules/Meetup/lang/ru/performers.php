<?php

declare(strict_types=1);

// Colonne, filtri e azioni della tabella relatori (Tables\PerformersTable).
return [
    'fields' => [
        'photo' => [
            'label' => 'Фото',
        ],
        'name' => [
            'label' => 'Имя',
        ],
        'type' => [
            'label' => 'Роль',
        ],
        'email' => [
            'label' => 'Эл. почта',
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
            'label' => 'Новый спикер',
            'tooltip' => 'Новый спикер',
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
