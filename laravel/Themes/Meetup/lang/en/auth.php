<?php

declare(strict_types=1);

return [
    'layout' => [
        'privacy' => [
            'label' => 'Privacy',
        ],
        'legal_notes' => [
            'label' => 'Legal notes',
        ],
        'accessibility' => [
            'label' => 'Accessibility statement',
        ],
        'support' => [
            'title' => 'Support',
        ],
        'guide' => [
            'label' => 'Guide',
        ],
        'agid_compliance' => [
            'message' => 'Compliant with the AGID guidelines for digital services of the Public Administration',
        ],
    ],
    'register' => [
        // Vantaggi accanto al modulo di registrazione (prima in gdpr::register, tolti dal modulo condiviso)
        'benefits' => [
            'heading' => 'Why sign up',
            'community' => ['title' => 'Join the community', 'cta' => 'Free registration for every meetup'],
            'tutorials' => ['title' => 'Talks and workshops', 'cta' => 'Learn from people who use Laravel every day'],
            'networking' => ['title' => 'Networking', 'cta' => 'Meet other developers over a pizza'],
        ],
        'toggle_password' => [
            'label' => 'Toggle password visibility',
        ],
        'required' => [
            'label' => 'Required',
        ],
    ],
    'logout' => [
        'in_progress' => 'Signing you out…',
        'goodbye' => [
            'message' => 'Goodbye',
        ],
    ],
    'password' => [
        'reset' => [
            'title' => 'Choose a new password',
            'label' => 'Reset password',
            'subtitle' => 'At least :min characters, with upper and lower case letters, a number and a symbol. Once saved, you\'re signed in straight away.',
            'email' => 'Email',
            'password' => 'New password',
            'password_confirmation' => 'Repeat the new password',
            'submit' => 'Save password',
        ],
        'email' => [
            'label' => 'Email address',
        ],
        'confirm_field' => [
            'label' => 'Confirm Password',
        ],
        'confirm' => [
            'title' => 'Confirm your password',
            'message' => 'Please confirm your password before continuing',
            'label' => 'Confirm password',
            'subtitle' => 'This is a protected area: enter your password again to continue.',
            'password' => 'Password',
            'forgot' => 'Forgot your password?',
            'submit' => 'Confirm',
        ],
        'forgot' => [
            'label' => 'Forgot your password?',
        ],
        'send_link' => [
            'label' => 'Send password reset link',
        ],
        'or' => [
            'label' => 'Or',
        ],
        'back_to_login' => [
            'label' => 'return to login',
        ],
        'request' => [
            'title' => 'Forgot your password?',
            'subtitle' => 'Enter your account email and we\'ll send you a link to choose a new one.',
            'email' => 'Email',
            'submit' => 'Send me the link',
            'back_to_login' => 'Back to sign in',
        ],
    ],
    'sections' => [
        'verify' => [
            'title' => 'Verify your email address',
        ],
    ],
    'verify' => [
        'or' => [
            'label' => 'Or',
        ],
        'sign_out' => [
            'label' => 'sign out',
        ],
        'resent' => 'We sent you a new confirmation link.',
        'instructions' => [
            'message' => 'Before proceeding, please check your email for a verification link. If you did not receive the email,',
        ],
        'request_another' => [
            'label' => 'click here to request another',
        ],
        'title' => 'Check your email',
        'subtitle' => 'We sent you a link to confirm your email address. Open it to finish signing up.',
        'resend' => 'Didn\'t get it? Send another one',
        'logout' => 'Sign out',
    ],
    'login' => [
        'page_title' => 'Sign in',
        'title' => 'Welcome back to Laravel Pizza Meetups!',
        'subtitle' => 'Sign in to join meetups and manage your registrations.',
    ],
];
