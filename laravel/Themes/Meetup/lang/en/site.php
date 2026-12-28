<?php

declare(strict_types=1);

/*
 * "Oven and tomato" design system copy (story 7-10). Facts only: numbers and dates come from the database.
 * @see Themes/Meetup/docs/design-system.md
 */
return [
    'theme' => [
        'toggle' => 'Dark theme',
    ],
    'next' => [
        'registered' => 'You\'re in',
        'label' => 'Next meetup',
        'save_seat' => 'Save your seat',
        'all_events' => 'All events',
        'details' => 'See details',
        'spots_of' => '{1} :left seat left of :max|[0,*] :left seats left of :max',
        'spots_short' => '{1} :count seat left|[0,*] :count seats left',
        'free' => 'Free',
        'full' => 'Fully booked',
        'few_left' => '{1} Last seat|[2,*] Last :count seats',
    ],
    'hero' => [
        'title' => 'Free Laravel meetups, with pizza.',
        'lead' => 'Technical talks on Laravel, Filament and Livewire, Q&A and an evening together.',
    ],
    'empty' => [
        'title' => 'No meetups scheduled yet',
        'text' => 'We will announce the next one here. Meanwhile, see how the last one went, or propose a talk.',
        'last_label' => 'How the last one went',
        'past_events' => 'Past events',
        'propose' => 'Propose a talk',
    ],
    'upcoming' => [
        'title' => 'Coming up',
    ],
    'evening' => [
        'title' => 'What a Laravel Pizza night looks like',
        'steps' => [
            'arrive' => [
                'title' => 'Arrival and pizza',
                'text' => 'Say hello, grab a slice and find a seat.',
            ],
            'talks' => [
                'title' => 'The talks',
                'text' => 'One or more technical talks on Laravel, Filament and Livewire, with real code.',
            ],
            'questions' => [
                'title' => 'Q&A and chat',
                'text' => 'Time for questions and for getting to know each other.',
            ],
        ],
        'note' => 'Sign up for free on the site, get the confirmation by email and give your seat back anytime.',
    ],
    'stats' => [
        'title' => 'So far',
        'meetups' => '{1} meetup held|[0,*] meetups held',
        'registrations' => '{1} registration|[0,*] registrations',
        'cities' => '{1} city|[0,*] cities',
    ],
    'propose' => [
        'title' => 'Propose a talk or host a meetup',
        'text' => 'We are looking for speakers and venues. Write to us and let\'s talk.',
        'cta' => 'Write to us',
    ],
    'cta' => [
        'title' => 'Save your seat at the next meetup',
        'text' => 'It\'s free. We email you a confirmation and you can give your seat back anytime.',
        'no_event_title' => 'See you at the next meetup',
        'no_event_text' => 'Create an account: when registrations open you save your seat in one click.',
        'create_account' => 'Create account',
    ],
    'card' => [
        'details' => 'Details',
    ],
    'event' => [
        'where' => 'Where',
        'when' => 'When',
        'program' => 'Programme',
        'join_title' => 'Save your seat',
        'sticky_label' => 'Event registration',
        'organized_by' => 'Organised by :name',
        'map' => 'Open in maps',
        'roles' => [
            'speaker' => 'Speaker',
            'host' => 'Host',
            'moderator' => 'Moderator',
        ],
    ],
    'about' => [
        'hero_title' => 'About us',
        'hero_lead' => 'A community of Laravel developers who meet in person, with pizza at the centre.',
        'story_title' => 'Our idea',
        'story' => "Laravel Pizza Meetups starts from a simple idea: you learn better by talking with other people who use the same tools.\n\nEvery meetup has one or more technical talks, time for questions and time to get to know each other. You sign up for free on the site, get a confirmation by email and can give your seat back whenever you want.\n\nWhether you are just starting with Laravel or have used it for years, you are welcome.",
        'values_title' => 'What drives every meetup',
        'values' => [
            'community' => [
                'title' => 'Community first',
                'text' => 'A welcoming place for everyone: beginners and experts at the same table.',
            ],
            'learning' => [
                'title' => 'Learning together',
                'text' => 'Practical talks, real code and questions without embarrassment.',
            ],
            'open_source' => [
                'title' => 'Open source',
                'text' => 'We use and support the open source ecosystem of Laravel, Filament and Livewire.',
            ],
        ],
    ],
    'contact' => [
        'hero_title' => 'Contact',
        'hero_lead' => 'A question, a talk to propose or a venue for a meetup: write to us.',
        'general_label' => 'Questions about events',
        'partners_label' => 'Sponsors and venues',
        'form_title' => 'Send us a message',
    ],
    'register' => [
        'title' => 'Create account',
        'lead' => 'You need it to save seats at meetups and find your events again.',
        'benefits' => [
            'seat' => 'Save your seat at meetups in one click.',
            'email' => 'Get the confirmation and the reminder by email.',
            'free' => 'It\'s free and you can delete your account anytime.',
        ],
        'have_account' => 'Already have an account?',
    ],
    'login' => [
        'title' => 'Log in',
        'lead' => 'To save seats and see your events.',
        'no_account' => 'No account yet?',
    ],
];
