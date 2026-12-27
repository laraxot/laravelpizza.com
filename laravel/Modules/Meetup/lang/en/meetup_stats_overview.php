<?php

declare(strict_types=1);

return [
    'stats' => [
        'registrations' => [
            'label' => 'Sign-ups in the last 30 days',
            'more' => ':count more than the previous 30 days',
            'less' => ':count fewer than the previous 30 days',
        ],
        'free_seats' => [
            'label' => 'Free seats in upcoming events',
            'description' => '{0} No upcoming published event|{1} In :count published event|[2,*] In :count published events',
        ],
        'next_event' => [
            'label' => 'Next event',
            'none' => 'None',
            'create' => 'Create the next meetup',
        ],
        'drafts' => [
            'label' => 'Drafts',
            'pending' => 'To complete and publish',
            'none' => 'Everything is published',
        ],
    ],
];
