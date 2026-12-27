<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Sponsor',
        ],
        'contact' => [
            'heading' => 'Ansprechpartner',
        ],
        'logo' => [
            'heading' => 'Logo',
        ],
        'visibility' => [
            'heading' => 'Sichtbarkeit',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Name',
        ],
        'description' => [
            'label' => 'Beschreibung',
            'helper_text' => 'Ein oder zwei Sätze: wer sie sind und warum sie die Meetups unterstützen.',
        ],
        'contact_name' => [
            'label' => 'Name des Ansprechpartners',
        ],
        'contact_email' => [
            'label' => 'E-Mail des Ansprechpartners',
            'helper_text' => 'Nur für Veranstalter sichtbar.',
        ],
        'logo' => [
            'label' => 'Logo',
            'helper_text' => 'PNG oder WebP mit transparentem Hintergrund, im Querformat, höchstens 2 MB.',
        ],
        'level' => [
            'label' => 'Stufe',
            'helper_text' => 'Bestimmt Größe und Reihenfolge auf der Eventseite.',
            'options' => [
                'platinum' => 'Platin',
                'gold' => 'Gold',
                'silver' => 'Silber',
                'bronze' => 'Bronze',
                'community' => 'Community',
            ],
        ],
        'order' => [
            'label' => 'Reihenfolge',
            'helper_text' => 'Kleinere Zahl = weiter vorne innerhalb derselben Stufe.',
        ],
    ],
];
