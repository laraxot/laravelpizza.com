<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Спикеры',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Спикер',
    'plural_label' => 'Спикеры',
    'create_title' => 'Новый спикер',
    'edit_title' => 'Редактировать спикера',
    'empty_state' => [
        'heading' => 'Спикеров пока нет',
        'description' => 'Добавьте тех, кто выступает, ведёт или модерирует, а затем свяжите их с событиями.',
    ],
    'delete_confirmation' => '{0} Спикер не связан ни с одним событием.|{1} Спикер будет удалён из 1 события.|[2,*] Спикер будет удалён из :count событий.',
    'actions' => [
        'create' => [
            'label' => 'Новый спикер',
            'tooltip' => 'Новый спикер',
        ],
        'delete' => [
            'label' => 'Удалить',
        ],
    ],
];
