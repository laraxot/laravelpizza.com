<?php

declare(strict_types=1);

// Resource sponsor: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Patrocinadores',
        'group' => '',
        'icon' => 'heroicon-o-building-office',
        'sort' => 14,
    ],
    'label' => 'Patrocinador',
    'plural_label' => 'Patrocinadores',
    'create_title' => 'Nuevo patrocinador',
    'edit_title' => 'Editar patrocinador',
    'empty_state' => [
        'heading' => 'Aún no hay patrocinadores',
        'description' => 'Añade las empresas que apoyan tus meetups: el logo y el nivel aparecen en la página del evento.',
    ],
    'delete_confirmation' => '{0} El patrocinador no está vinculado a ningún evento.|{1} El patrocinador se quitará de 1 evento.|[2,*] El patrocinador se quitará de :count eventos.',
    'actions' => [
        'create' => [
            'label' => 'Nuevo patrocinador',
            'tooltip' => 'Nuevo patrocinador',
        ],
        'delete' => [
            'label' => 'Eliminar',
        ],
    ],
];
