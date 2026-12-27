<?php

declare(strict_types=1);

// Resource venue: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Venues',
        'group' => '',
        'icon' => 'heroicon-o-map-pin',
        'sort' => 12,
    ],
    'label' => 'Venue',
    'plural_label' => 'Venues',
    'create_title' => 'New venue',
    'edit_title' => 'Edit venue',
    'empty_state' => [
        'heading' => 'No venues yet',
        'description' => 'Add the places where your meetups happen: address and map go on the event page.',
    ],
    'delete_confirmation' => '{0} The venue is not used by any event.|{1} 1 event will lose its venue (the city stays).|[2,*] :count events will lose their venue (the city stays).',
    'actions' => [
        'create' => [
            'label' => 'New venue',
            'tooltip' => 'New venue',
        ],
        'delete' => [
            'label' => 'Delete',
        ],
    ],
];
