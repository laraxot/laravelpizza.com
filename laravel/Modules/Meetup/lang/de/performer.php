<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Referenten',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Referent',
    'plural_label' => 'Referenten',
    'create_title' => 'Neuer Referent',
    'edit_title' => 'Referent bearbeiten',
    'empty_state' => [
        'heading' => 'Noch keine Referenten',
        'description' => 'Füge die Personen hinzu, die sprechen, moderieren oder durch den Abend führen, und verknüpfe sie mit deinen Events.',
    ],
    'delete_confirmation' => '{0} Der Referent ist mit keinem Event verknüpft.|{1} Der Referent wird aus 1 Event entfernt.|[2,*] Der Referent wird aus :count Events entfernt.',
    'actions' => [
        'create' => [
            'label' => 'Neuer Referent',
            'tooltip' => 'Neuer Referent',
        ],
        'delete' => [
            'label' => 'Löschen',
        ],
    ],
];
