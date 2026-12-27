<?php

declare(strict_types=1);

// Resource sponsor: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Sponsoren',
        'group' => '',
        'icon' => 'heroicon-o-building-office',
        'sort' => 14,
    ],
    'label' => 'Sponsor',
    'plural_label' => 'Sponsoren',
    'create_title' => 'Neuer Sponsor',
    'edit_title' => 'Sponsor bearbeiten',
    'empty_state' => [
        'heading' => 'Noch keine Sponsoren',
        'description' => 'Füge die Unternehmen hinzu, die deine Meetups unterstützen: Logo und Stufe erscheinen auf der Eventseite.',
    ],
    'delete_confirmation' => '{0} Der Sponsor ist mit keinem Event verknüpft.|{1} Der Sponsor wird aus 1 Event entfernt.|[2,*] Der Sponsor wird aus :count Events entfernt.',
    'actions' => [
        'create' => [
            'label' => 'Neuer Sponsor',
            'tooltip' => 'Neuer Sponsor',
        ],
        'delete' => [
            'label' => 'Löschen',
        ],
    ],
];
