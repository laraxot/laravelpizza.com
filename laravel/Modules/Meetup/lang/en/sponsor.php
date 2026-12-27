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
    'create_title' => 'New sponsor',
    'edit_title' => 'Edit sponsor',
    'empty_state' => [
        'heading' => 'No sponsors yet',
        'description' => 'Add the companies that support your meetups: logo and tier appear on the event page.',
    ],
    'delete_confirmation' => '{0} The sponsor is not linked to any event.|{1} The sponsor will be removed from 1 event.|[2,*] The sponsor will be removed from :count events.',
    'actions' => [
        'create' => [
            'label' => 'New sponsor',
            'tooltip' => 'New sponsor',
        ],
        'delete' => [
            'label' => 'Delete',
        ],
    ],
];
