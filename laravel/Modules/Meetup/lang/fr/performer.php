<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Intervenants',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Intervenant',
    'plural_label' => 'Intervenants',
    'create_title' => 'Nouvel intervenant',
    'edit_title' => 'Modifier l\'intervenant',
    'empty_state' => [
        'heading' => 'Aucun intervenant',
        'description' => 'Ajoutez les personnes qui parlent, animent ou modèrent, puis reliez-les à vos événements.',
    ],
    'delete_confirmation' => '{0} L\'intervenant n\'est lié à aucun événement.|{1} L\'intervenant sera retiré d\'1 événement.|[2,*] L\'intervenant sera retiré de :count événements.',
    'actions' => [
        'create' => [
            'label' => 'Nouvel intervenant',
            'tooltip' => 'Nouvel intervenant',
        ],
        'delete' => [
            'label' => 'Supprimer',
        ],
    ],
];
