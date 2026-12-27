<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Relatori',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Relatore',
    'plural_label' => 'Relatori',
    'create_title' => 'Nuovo relatore',
    'edit_title' => 'Modifica relatore',
    'empty_state' => [
        'heading' => 'Nessun relatore',
        'description' => 'Aggiungi chi parla, presenta o modera: poi lo colleghi agli eventi.',
    ],
    'delete_confirmation' => '{0} Il relatore non è collegato a nessun evento.|{1} Il relatore sarà tolto da 1 evento.|[2,*] Il relatore sarà tolto da :count eventi.',
    'actions' => [
        'create' => [
            'label' => 'Nuovo relatore',
            'tooltip' => 'Nuovo relatore',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
];
