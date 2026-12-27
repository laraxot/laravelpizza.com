<?php

declare(strict_types=1);

// Resource sponsor: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Sponsor',
        'group' => '',
        'icon' => 'heroicon-o-building-office',
        'sort' => 14,
    ],
    'label' => 'Sponsor',
    'plural_label' => 'Sponsor',
    'create_title' => 'Nuovo sponsor',
    'edit_title' => 'Modifica sponsor',
    'empty_state' => [
        'heading' => 'Nessuno sponsor',
        'description' => 'Aggiungi chi sostiene i meetup: logo e livello compaiono nella pagina dell\'evento.',
    ],
    'delete_confirmation' => '{0} Lo sponsor non è collegato a nessun evento.|{1} Lo sponsor sarà tolto da 1 evento.|[2,*] Lo sponsor sarà tolto da :count eventi.',
    'actions' => [
        'create' => [
            'label' => 'Nuovo sponsor',
            'tooltip' => 'Nuovo sponsor',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
];
