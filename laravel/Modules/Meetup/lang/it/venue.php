<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Sedi',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Sede',
    'plural_label' => 'Sedi',
    'create_title' => 'Nuova sede',
    'edit_title' => 'Modifica sede',
    'empty_state' => [
        'heading' => 'Nessuna sede',
        'description' => 'Aggiungi i luoghi dove si tengono i meetup: indirizzo e mappa finiscono nella pagina dell\'evento.',
    ],
    'delete_confirmation' => '{0} La sede non è usata da nessun evento.|{1} 1 evento resterà senza sede (resta la città).|[2,*] :count eventi resteranno senza sede (resta la città).',
    'actions' => [
        'create' => [
            'label' => 'Nuova sede',
            'tooltip' => 'Nuova sede',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
];
