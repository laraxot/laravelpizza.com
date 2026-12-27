<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Ponentes',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Ponente',
    'plural_label' => 'Ponentes',
    'create_title' => 'Nuevo ponente',
    'edit_title' => 'Editar ponente',
    'empty_state' => [
        'heading' => 'Aún no hay ponentes',
        'description' => 'Añade a quien habla, presenta o modera y luego vincúlalo a tus eventos.',
    ],
    'delete_confirmation' => '{0} El ponente no está vinculado a ningún evento.|{1} El ponente se quitará de 1 evento.|[2,*] El ponente se quitará de :count eventos.',
    'actions' => [
        'create' => [
            'label' => 'Nuevo ponente',
            'tooltip' => 'Nuevo ponente',
        ],
        'delete' => [
            'label' => 'Eliminar',
        ],
    ],
];
