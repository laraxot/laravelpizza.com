<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Eventos',
        'group' => '', // niente gruppo: il pannello ha quattro voci (story 7-11)
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
    ],
    'actions' => [
    ],
    // Back office (story 7-11): tab della lista, azioni della modifica, stato vuoto.
    'tabs' => [
        'upcoming' => 'Próximos',
        'drafts' => 'Borradores',
        'past' => 'Pasados',
        'all' => 'Todos',
        'details' => 'Detalles',
    ],
    'admin_actions' => [
        'view_public' => ['label' => 'Ver en el sitio'],
        'replicate' => [
            'label' => 'Duplicar',
            'modal_heading' => '¿Duplicar el evento?',
            'modal_description' => 'La copia empieza como borrador, sin asistentes, con los mismos ponentes y patrocinadores.',
            'title_prefix' => 'Copia de',
        ],
    ],
    'empty_state' => [
        'heading' => 'No hay eventos',
        'description' => 'Crea el próximo meetup.',
    ],
    // Registro attività (DeleteEventAction)
    'activity' => [
        'deleted' => 'Evento eliminado',
    ],
];
