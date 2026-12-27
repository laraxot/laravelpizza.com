<?php

declare(strict_types=1);

// Modulo evento (EventResource/Schemas/EventForm): qui solo le voci tradotte; le altre ricadono sulla lingua di riserva.
return [
    'fields' => [
        'organizer_id' => [
            'label' => 'Organisateur',
            'helper_text' => 'Qui gère l\'événement dans le panneau : seule cette personne (et le super-admin) peut le voir et le modifier. Laissez vide pour garder l\'événement vous-même.',
        ],
    ],
];
