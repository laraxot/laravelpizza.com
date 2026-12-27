<?php

declare(strict_types=1);

// Etichette del form evento (EventResource/Schemas/EventForm): stessi testi di event.php.
return [
    'sections' => [
        'details' => [
            'heading' => 'Content',
        ],
        'people' => [
            'heading' => 'Speakers and sponsors',
        ],
        'when' => [
            'heading' => 'When',
        ],
        'where' => [
            'heading' => 'Where',
        ],
        'publish' => [
            'heading' => 'Status and seats',
        ],
        'Event Details' => [
            'label' => 'Event details',
            'heading' => 'Event details',
        ],
        'Speakers and sponsors' => [
            'label' => 'Speakers and sponsors',
            'heading' => 'Speakers and sponsors',
        ],
    ],
    'fields' => [
        'organizer_id' => [
            'label' => 'Organizer',
            'helper_text' => 'Who manages the event in the panel: only this person (and the super-admin) can see and edit it. Leave it empty to keep the event yourself.',
        ],
        'event_attendance_mode' => [
            'label' => 'Format',
            'placeholder' => '',
            'helper_text' => 'In person, online or hybrid: decides which fields are needed.',
            'description' => '',
            'tooltip' => '',
        ],
        'url' => [
            'label' => 'Online link',
            'placeholder' => '',
            'helper_text' => 'Address of the live stream or virtual room. Required for an online event.',
            'description' => '',
            'tooltip' => '',
        ],
        'event_status' => [
            'label' => 'Event status',
            'placeholder' => '',
            'helper_text' => 'For search engines: scheduled, postponed, moved online, cancelled.',
            'description' => '',
            'tooltip' => '',
        ],
        'in_language' => [
            'label' => 'Language',
            'placeholder' => '',
            'helper_text' => 'Language the event is held in.',
            'description' => '',
            'tooltip' => '',
        ],
        'location_id' => [
            'label' => 'Venue',
            'placeholder' => '',
            'helper_text' => 'Optional: pick a saved venue or create a new one.',
            'description' => '',
            'tooltip' => '',
        ],
        'performers' => [
            'label' => 'Speakers',
            'placeholder' => '',
            'helper_text' => 'Who is speaking at the event.',
            'description' => '',
            'tooltip' => '',
        ],
        'sponsors' => [
            'label' => 'Sponsors',
            'placeholder' => '',
            'helper_text' => 'Who supports the event.',
            'description' => '',
            'tooltip' => '',
        ],
        'title' => [
            'label' => 'Title',
            'placeholder' => 'E.g. Laravel 13 and Filament 5: what changes',
            'helper_text' => 'The event name, as attendees will see it.',
            'description' => '',
            'tooltip' => '',
        ],
        'description' => [
            'label' => 'Description',
            'placeholder' => 'Topics, audience, what to bring…',
            'helper_text' => 'Free text shown on the event page.',
            'description' => '',
            'tooltip' => '',
        ],
        'start_date' => [
            'label' => 'Starts',
            'placeholder' => '',
            'helper_text' => 'Start date and time.',
            'description' => '',
            'tooltip' => '',
        ],
        'end_date' => [
            'label' => 'Ends',
            'placeholder' => '',
            'helper_text' => 'End date and time.',
            'description' => '',
            'tooltip' => '',
        ],
        'location' => [
            'label' => 'City or place',
            'placeholder' => 'E.g. Milan',
            'helper_text' => 'Shown on the event card; required if you do not pick a saved venue.',
            'description' => '',
            'tooltip' => '',
        ],
        'status' => [
            'label' => 'Publication',
            'placeholder' => '',
            'helper_text' => 'Only "Published" events are visible on the site.',
            'description' => '',
            'tooltip' => '',
            'options' => [
                'draft' => 'Draft',
                'published' => 'Published',
                'cancelled' => 'Cancelled',
                'pending' => 'Pending approval',
            ],
        ],
        'attendees_count' => [
            'label' => 'Registered',
            'placeholder' => '',
            'helper_text' => 'Calculated automatically: cannot be edited by hand.',
            'description' => '',
            'tooltip' => '',
        ],
        'max_attendees' => [
            'label' => 'Available seats',
            'placeholder' => 'E.g. 60',
            'helper_text' => 'Maximum number of attendees. Required, at least 1.',
            'description' => '',
            'tooltip' => '',
        ],
        'cover_image' => [
            'label' => 'Cover image',
            'placeholder' => '',
            'helper_text' => 'Optional: shown at the top of the event page.',
            'description' => '',
            'tooltip' => '',
        ],
    ],
];
