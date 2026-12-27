<?php

declare(strict_types=1);

// Modulo evento (EventResource/Schemas/EventForm): qui solo le voci tradotte; le altre ricadono sulla lingua di riserva.
return [
    'fields' => [
        'organizer_id' => [
            'label' => 'Veranstalter',
            'helper_text' => 'Wer das Event im Panel verwaltet: nur diese Person (und der Super-Admin) sieht und bearbeitet es. Leer lassen, um das Event selbst zu behalten.',
        ],
    ],
];
