<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Log notifiche',
        'group' => 'Sistema',
        'icon' => 'heroicon-o-bell',
        'sort' => 73,
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
        ],
        'applyTableColumnManager' => [
            'label' => 'applyTableColumnManager',
        ],
        'openColumnManager' => [
            'label' => 'openColumnManager',
        ],
        'resetColumnManager' => [
            'label' => 'resetColumnManager',
        ],
        'profile' => [
            'label' => 'profile',
        ],
        'logout' => [
            'label' => 'logout',
        ],
    ],
    'label' => 'notification log',
    'model' => [
        'singular' => 'log notifica',
        'plural' => 'Log delle notifiche',
        'create' => 'Nuovo log',
    ],
];
