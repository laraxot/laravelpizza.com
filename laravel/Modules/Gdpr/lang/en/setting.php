<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Settings',
        'group' => 'Configuration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Settings',
    'fields' => [
        'consent_lifetime' => [
            'label' => 'Cookie choice validity (days)',
            'placeholder' => '180',
            'helper_text' => 'The banner is not shown again before this period. The Italian regulator does not allow less than 6 months: minimum 180.',
            'tooltip' => '',
            'description' => '',
        ],
        'info_banner' => [
            'label' => 'Information bar for technical cookies',
            'placeholder' => '',
            'helper_text' => 'With technical cookies only the bar is not required: the cookie policy is enough. If off, the site opens without a bar. With analytics or marketing cookies the consent bar always appears.',
            'tooltip' => '',
            'description' => '',
        ],
        'policy_path' => [
            'label' => 'Cookie policy page',
            'placeholder' => '/cookie-policy',
            'helper_text' => 'Path without the language (e.g. /cookie-policy): the site adds the language prefix.',
            'tooltip' => '',
            'description' => '',
        ],
        'registration_ask_name' => [
            'label' => 'Ask for first and last name at sign-up',
            'placeholder' => '',
            'helper_text' => 'Off: only email and password are asked; the name is added later in the profile. Meanwhile the display name is the part of the email before the @.',
            'tooltip' => '',
            'description' => '',
        ],
        'registration_confirm_password' => [
            'label' => 'Ask to repeat the password',
            'placeholder' => '',
            'helper_text' => 'Off: a single password field with the Show password button.',
            'tooltip' => '',
            'description' => '',
        ],
        'registration_single_consent' => [
            'label' => 'Privacy and terms in one checkbox',
            'placeholder' => '',
            'helper_text' => 'One mandatory checkbox linking both documents. The two acceptance records are still saved separately. Marketing consent stays separate, optional and unchecked.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Save',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Save',
        ],
        'profile' => [
            'label' => 'Profile',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Log out',
        ],
    ],
];
