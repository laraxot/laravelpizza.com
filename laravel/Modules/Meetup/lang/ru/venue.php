<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Площадки',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Площадка',
    'plural_label' => 'Площадки',
    'create_title' => 'Новая площадка',
    'edit_title' => 'Редактировать площадку',
    'empty_state' => [
        'heading' => 'Площадок пока нет',
        'description' => 'Добавьте места проведения митапов: адрес и карта появятся на странице события.',
    ],
    'delete_confirmation' => '{0} Площадка не используется ни в одном событии.|{1} 1 событие останется без площадки (город сохранится).|[2,*] :count событий останутся без площадки (город сохранится).',
    'actions' => [
        'create' => [
            'label' => 'Новая площадка',
            'tooltip' => 'Новая площадка',
        ],
        'delete' => [
            'label' => 'Удалить',
        ],
    ],
];
