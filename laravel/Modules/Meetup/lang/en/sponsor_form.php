<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sponsor',
        ],
        'contact' => [
            'heading' => 'Contact person',
        ],
        'logo' => [
            'heading' => 'Logo',
        ],
        'visibility' => [
            'heading' => 'Visibility',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'description' => [
            'label' => 'Description',
            'helper_text' => 'One or two sentences: who they are and why they support the meetups.',
        ],
        'contact_name' => [
            'label' => 'Contact name',
        ],
        'contact_email' => [
            'label' => 'Contact email',
            'helper_text' => 'Visible to organizers only.',
        ],
        'logo' => [
            'label' => 'Logo',
            'helper_text' => 'PNG or WebP with a transparent background, landscape, up to 2 MB.',
        ],
        'level' => [
            'label' => 'Tier',
            'helper_text' => 'Sets size and order on the event page.',
            'options' => [
                'platinum' => 'Platinum',
                'gold' => 'Gold',
                'silver' => 'Silver',
                'bronze' => 'Bronze',
                'community' => 'Community',
            ],
        ],
        'order' => [
            'label' => 'Order',
            'helper_text' => 'Lower number = shown first within the same tier.',
        ],
    ],
];
