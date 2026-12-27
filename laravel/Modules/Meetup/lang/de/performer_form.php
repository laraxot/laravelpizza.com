<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Profil',
        ],
        'links' => [
            'heading' => 'Links',
        ],
        'photo' => [
            'heading' => 'Foto',
        ],
        'contact' => [
            'heading' => 'Privater Kontakt',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Vor- und Nachname',
        ],
        'type' => [
            'label' => 'Rolle',
            'helper_text' => 'So erscheint die Person im Programm.',
            'options' => [
                'speaker' => 'Referent',
                'host' => 'Gastgeber',
                'moderator' => 'Moderator',
            ],
        ],
        'company' => [
            'label' => 'Unternehmen',
            'placeholder' => 'Arbeitgeber',
        ],
        'bio' => [
            'label' => 'Kurzbiografie',
            'helper_text' => 'Zwei oder drei Zeilen dazu, wer die Person ist und worüber sie spricht (max. 2.000 Zeichen).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Nur der Benutzername.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Nur der Benutzername, ohne @.',
        ],
        'photo' => [
            'label' => 'Foto',
            'helper_text' => 'JPG, PNG oder WebP, höchstens 2 MB. Am besten quadratisch: es wird kreisförmig zugeschnitten.',
        ],
        'email' => [
            'label' => 'E-Mail',
            'helper_text' => 'Nur für Veranstalter sichtbar.',
        ],
    ],
];
