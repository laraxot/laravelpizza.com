<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Sedes',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Sede',
    'plural_label' => 'Sedes',
    'create_title' => 'Nueva sede',
    'edit_title' => 'Editar sede',
    'empty_state' => [
        'heading' => 'Aún no hay sedes',
        'description' => 'Añade los lugares de tus meetups: la dirección y el mapa aparecen en la página del evento.',
    ],
    'delete_confirmation' => '{0} La sede no la usa ningún evento.|{1} 1 evento se quedará sin sede (se mantiene la ciudad).|[2,*] :count eventos se quedarán sin sede (se mantiene la ciudad).',
    'actions' => [
        'create' => [
            'label' => 'Nueva sede',
            'tooltip' => 'Nueva sede',
        ],
        'delete' => [
            'label' => 'Eliminar',
        ],
    ],
];
