<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Profile',
        ],
        'links' => [
            'heading' => 'Links',
        ],
        'photo' => [
            'heading' => 'Photo',
        ],
        'contact' => [
            'heading' => 'Private contact',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Full name',
        ],
        'type' => [
            'label' => 'Role',
            'helper_text' => 'How they appear in the event schedule.',
            'options' => [
                'speaker' => 'Speaker',
                'host' => 'Host',
                'moderator' => 'Moderator',
            ],
        ],
        'company' => [
            'label' => 'Company',
            'placeholder' => 'Where they work',
        ],
        'bio' => [
            'label' => 'Bio',
            'helper_text' => 'Two or three lines on who they are and what they talk about (max 2,000 characters).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Username only.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Username only, without @.',
        ],
        'photo' => [
            'label' => 'Photo',
            'helper_text' => 'JPG, PNG or WebP, up to 2 MB. Square works best: it is cropped to a circle.',
        ],
        'email' => [
            'label' => 'Email',
            'helper_text' => 'Visible to organizers only.',
        ],
    ],
];
