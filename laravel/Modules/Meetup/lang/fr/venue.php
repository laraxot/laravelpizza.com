<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Lieux',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Lieu',
    'plural_label' => 'Lieux',
    'create_title' => 'Nouveau lieu',
    'edit_title' => 'Modifier le lieu',
    'empty_state' => [
        'heading' => 'Aucun lieu',
        'description' => 'Ajoutez les lieux de vos meetups : adresse et carte apparaissent sur la page de l\'événement.',
    ],
    'delete_confirmation' => '{0} Le lieu n\'est utilisé par aucun événement.|{1} 1 événement perdra son lieu (la ville reste).|[2,*] :count événements perdront leur lieu (la ville reste).',
    'actions' => [
        'create' => [
            'label' => 'Nouveau lieu',
            'tooltip' => 'Nouveau lieu',
        ],
        'delete' => [
            'label' => 'Supprimer',
        ],
    ],
];
