<?php

declare(strict_types=1);

// Resource performer: menu, titoli, stato vuoto, conferma di eliminazione (Modules/Meetup/docs/back-office-catalog.md).
return [
    'navigation' => [
        'label' => 'Speakers',
        'group' => '',
        'icon' => 'heroicon-o-microphone',
        'sort' => 13,
    ],
    'label' => 'Speaker',
    'plural_label' => 'Speakers',
    'create_title' => 'New speaker',
    'edit_title' => 'Edit speaker',
    'empty_state' => [
        'heading' => 'No speakers yet',
        'description' => 'Add the people who speak, host or moderate, then link them to your events.',
    ],
    'delete_confirmation' => '{0} The speaker is not linked to any event.|{1} The speaker will be removed from 1 event.|[2,*] The speaker will be removed from :count events.',
    'actions' => [
        'create' => [
            'label' => 'New speaker',
            'tooltip' => 'New speaker',
        ],
        'delete' => [
            'label' => 'Delete',
        ],
    ],
];
