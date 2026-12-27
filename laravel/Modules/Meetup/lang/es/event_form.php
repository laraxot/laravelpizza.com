<?php

declare(strict_types=1);

// Modulo evento (EventResource/Schemas/EventForm): qui solo le voci tradotte; le altre ricadono sulla lingua di riserva.
return [
    'fields' => [
        'organizer_id' => [
            'label' => 'Organizador',
            'helper_text' => 'Quién gestiona el evento en el panel: solo esa persona (y el super-admin) puede verlo y editarlo. Déjalo vacío para quedarte tú con el evento.',
        ],
    ],
];
