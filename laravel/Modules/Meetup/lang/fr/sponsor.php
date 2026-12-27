<?php

declare(strict_types=1);

// Resource sponsor: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Sponsors',
        'group' => '',
        'icon' => 'heroicon-o-building-office',
        'sort' => 14,
    ],
    'label' => 'Sponsor',
    'plural_label' => 'Sponsors',
    'create_title' => 'Nouveau sponsor',
    'edit_title' => 'Modifier le sponsor',
    'empty_state' => [
        'heading' => 'Aucun sponsor',
        'description' => 'Ajoutez les entreprises qui soutiennent vos meetups : logo et niveau apparaissent sur la page de l\'événement.',
    ],
    'delete_confirmation' => '{0} Le sponsor n\'est lié à aucun événement.|{1} Le sponsor sera retiré d\'1 événement.|[2,*] Le sponsor sera retiré de :count événements.',
    'actions' => [
        'create' => [
            'label' => 'Nouveau sponsor',
            'tooltip' => 'Nouveau sponsor',
        ],
        'delete' => [
            'label' => 'Supprimer',
        ],
    ],
];
