<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sponsor',
        ],
        'contact' => [
            'heading' => 'Contact',
        ],
        'logo' => [
            'heading' => 'Logo',
        ],
        'visibility' => [
            'heading' => 'Visibilité',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nom',
        ],
        'description' => [
            'label' => 'Description',
            'helper_text' => 'Une ou deux phrases : qui ils sont et pourquoi ils soutiennent les meetups.',
        ],
        'contact_name' => [
            'label' => 'Nom du contact',
        ],
        'contact_email' => [
            'label' => 'E-mail du contact',
            'helper_text' => 'Visible uniquement par les organisateurs.',
        ],
        'logo' => [
            'label' => 'Logo',
            'helper_text' => 'PNG ou WebP sur fond transparent, format paysage, 2 Mo maximum.',
        ],
        'level' => [
            'label' => 'Niveau',
            'helper_text' => 'Détermine la taille et l\'ordre sur la page de l\'événement.',
            'options' => [
                'platinum' => 'Platine',
                'gold' => 'Or',
                'silver' => 'Argent',
                'bronze' => 'Bronze',
                'community' => 'Communauté',
            ],
        ],
        'order' => [
            'label' => 'Ordre',
            'helper_text' => 'Plus petit nombre = affiché en premier à niveau égal.',
        ],
    ],
];
