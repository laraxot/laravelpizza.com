<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Orte',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Ort',
    'plural_label' => 'Orte',
    'create_title' => 'Neuer Ort',
    'edit_title' => 'Ort bearbeiten',
    'empty_state' => [
        'heading' => 'Noch keine Orte',
        'description' => 'Füge die Orte deiner Meetups hinzu: Adresse und Karte erscheinen auf der Eventseite.',
    ],
    'delete_confirmation' => '{0} Der Ort wird von keinem Event verwendet.|{1} 1 Event verliert seinen Ort (die Stadt bleibt).|[2,*] :count Events verlieren ihren Ort (die Stadt bleibt).',
    'actions' => [
        'create' => [
            'label' => 'Neuer Ort',
            'tooltip' => 'Neuer Ort',
        ],
        'delete' => [
            'label' => 'Löschen',
        ],
    ],
];
