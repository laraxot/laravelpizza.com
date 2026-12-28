<?php

declare(strict_types=1);

/*
 * Textos del sistema de diseño «Horno y tomate» (historia 7-10). Solo hechos: números y fechas vienen de la base de datos.
 * @see Themes/Meetup/docs/design-system.md
 */
return [
    'theme' => [
        'toggle' => 'Tema oscuro',
    ],
    'next' => [
        'registered' => 'Estás inscrito',
        'label' => 'Próximo encuentro',
        'save_seat' => 'Reserva tu plaza',
        'all_events' => 'Todos los eventos',
        'details' => 'Ver detalles',
        'spots_of' => '{1} :left plaza libre de :max|[0,*] :left plazas libres de :max',
        'spots_short' => '{1} :count plaza libre|[0,*] :count plazas libres',
        'free' => 'Gratis',
        'full' => 'Completo',
        'few_left' => '{1} Última plaza|[2,*] Últimas :count plazas',
    ],
    'hero' => [
        'title' => 'Meetups de Laravel gratuitos, con pizza.',
        'lead' => 'Charlas técnicas sobre Laravel, Filament y Livewire, preguntas y una velada juntos.',
    ],
    'empty' => [
        'title' => 'Por ahora no hay encuentros programados',
        'text' => 'Anunciaremos el próximo aquí. Mientras tanto, mira cómo fue el último o propón una charla.',
        'last_label' => 'Cómo fue el último',
        'past_events' => 'Eventos pasados',
        'propose' => 'Proponer una charla',
    ],
    'upcoming' => [
        'title' => 'Próximamente',
    ],
    'evening' => [
        'title' => 'Así es una velada de Laravel Pizza',
        'steps' => [
            'arrive' => [
                'title' => 'Llegada y pizza',
                'text' => 'Saludas, coges una porción y buscas sitio.',
            ],
            'talks' => [
                'title' => 'Las charlas',
                'text' => 'Una o más charlas técnicas sobre Laravel, Filament y Livewire, con código real.',
            ],
            'questions' => [
                'title' => 'Preguntas y charla',
                'text' => 'Tiempo para preguntas y para conocerse.',
            ],
        ],
        'note' => 'Te inscribes gratis en la web, recibes la confirmación por email y puedes liberar tu plaza cuando quieras.',
    ],
    'stats' => [
        'title' => 'Hasta ahora',
        'meetups' => '{1} encuentro celebrado|[0,*] encuentros celebrados',
        'registrations' => '{1} inscripción|[0,*] inscripciones',
        'cities' => '{1} ciudad|[0,*] ciudades',
    ],
    'propose' => [
        'title' => 'Propón una charla o acoge un meetup',
        'text' => 'Buscamos ponentes y espacios. Escríbenos y lo hablamos.',
        'cta' => 'Escríbenos',
    ],
    'cta' => [
        'title' => 'Reserva tu plaza en el próximo meetup',
        'text' => 'Es gratis. Te enviamos la confirmación por email y puedes liberar tu plaza cuando quieras.',
        'no_event_title' => 'Te esperamos en el próximo meetup',
        'no_event_text' => 'Crea tu cuenta: cuando abramos las inscripciones reservarás tu plaza con un clic.',
        'create_account' => 'Crear cuenta',
    ],
    'card' => [
        'details' => 'Detalles',
    ],
    'event' => [
        'where' => 'Dónde',
        'when' => 'Cuándo',
        'program' => 'Programa',
        'join_title' => 'Reserva tu plaza',
        'sticky_label' => 'Inscripción al evento',
        'organized_by' => 'Organizado por :name',
        'map' => 'Abrir en el mapa',
        'roles' => [
            'speaker' => 'Ponente',
            'host' => 'Presentador',
            'moderator' => 'Moderador',
        ],
    ],
    'about' => [
        'hero_title' => 'Quiénes somos',
        'hero_lead' => 'Una comunidad de desarrolladores Laravel que se reúne en persona, con la pizza en el centro.',
        'story_title' => 'Nuestra idea',
        'story' => "Laravel Pizza Meetups nace de una idea sencilla: se aprende mejor hablando con otras personas que usan las mismas herramientas.\n\nCada encuentro tiene una o más charlas técnicas, tiempo para preguntas y tiempo para conocerse. La inscripción en la web es gratuita, la confirmación llega por email y puedes liberar tu plaza cuando quieras.\n\nTanto si empiezas con Laravel como si lo usas desde hace años, eres bienvenido.",
        'values_title' => 'Lo que guía cada encuentro',
        'values' => [
            'community' => [
                'title' => 'Primero la comunidad',
                'text' => 'Un ambiente acogedor para todos: principiantes y expertos en la misma mesa.',
            ],
            'learning' => [
                'title' => 'Aprender juntos',
                'text' => 'Charlas prácticas, código real y preguntas sin vergüenza.',
            ],
            'open_source' => [
                'title' => 'Código abierto',
                'text' => 'Usamos y apoyamos el ecosistema de código abierto de Laravel, Filament y Livewire.',
            ],
        ],
    ],
    'contact' => [
        'hero_title' => 'Contacto',
        'hero_lead' => 'Una pregunta, una charla que proponer o un espacio para un meetup: escríbenos.',
        'general_label' => 'Preguntas sobre los eventos',
        'partners_label' => 'Patrocinadores y espacios',
        'form_title' => 'Envíanos un mensaje',
    ],
    'register' => [
        'title' => 'Crear cuenta',
        'lead' => 'La necesitas para reservar plazas en los meetups y encontrar tus eventos.',
        'benefits' => [
            'seat' => 'Reservas tu plaza en los encuentros con un clic.',
            'email' => 'Recibes la confirmación y el recordatorio por email.',
            'free' => 'Es gratis y puedes borrar la cuenta cuando quieras.',
        ],
        'have_account' => '¿Ya tienes cuenta?',
    ],
    'login' => [
        'title' => 'Iniciar sesión',
        'lead' => 'Para reservar plazas y ver tus eventos.',
        'no_account' => '¿Aún no tienes cuenta?',
    ],
];
