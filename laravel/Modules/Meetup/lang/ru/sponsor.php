<?php

declare(strict_types=1);

// Resource sponsor: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Спонсоры',
        'group' => '',
        'icon' => 'heroicon-o-building-office',
        'sort' => 14,
    ],
    'label' => 'Спонсор',
    'plural_label' => 'Спонсоры',
    'create_title' => 'Новый спонсор',
    'edit_title' => 'Редактировать спонсора',
    'empty_state' => [
        'heading' => 'Спонсоров пока нет',
        'description' => 'Добавьте компании, которые поддерживают митапы: логотип и уровень появятся на странице события.',
    ],
    'delete_confirmation' => '{0} Спонсор не связан ни с одним событием.|{1} Спонсор будет удалён из 1 события.|[2,*] Спонсор будет удалён из :count событий.',
    'actions' => [
        'create' => [
            'label' => 'Новый спонсор',
            'tooltip' => 'Новый спонсор',
        ],
        'delete' => [
            'label' => 'Удалить',
        ],
    ],
];
