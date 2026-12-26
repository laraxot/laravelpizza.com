<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Evento',
        'plural_label' => 'Eventos',
        'group' => 'Meetup',
        'icon' => 'heroicon-o-calendar',
        'sort' => 11,
    ],
    'label' => 'Evento',
    'plural_label' => 'Eventos',
    'fields' => [
        'date' => [
            'label' => 'Fecha',
            'placeholder' => 'Seleccionar fecha',
            'tooltip' => 'Fecha del evento',
            'helper_text' => '',
            'description' => 'La fecha en la que se llevará a cabo el evento',
            'icon' => 'heroicon-o-calendar',
            'color' => 'primary',
        ],
        'time' => [
            'label' => 'Hora',
            'placeholder' => 'Ingresar hora',
            'tooltip' => 'Hora de inicio y fin del evento',
            'helper_text' => '',
            'description' => 'El horario programado para el evento',
            'icon' => 'heroicon-o-clock',
            'color' => 'primary',
        ],
        'location' => [
            'label' => 'Ubicación',
            'placeholder' => 'Buscar ubicación',
            'tooltip' => 'Dirección o lugar del evento',
            'helper_text' => '',
            'description' => 'El lugar físico o virtual del evento',
            'icon' => 'heroicon-o-map-pin',
            'color' => 'primary',
        ],
        'about_this_event' => [
            'label' => 'Sobre este evento',
            'placeholder' => '',
            'tooltip' => 'Detalles y descripción del evento',
            'helper_text' => '',
            'description' => 'Sección descriptiva completa con los detalles del evento',
            'icon' => 'heroicon-o-information-circle',
            'color' => 'info',
        ],
        'attendees' => [
            'label' => 'Asistentes',
            'placeholder' => '',
            'tooltip' => 'Lista de participantes registrados',
            'helper_text' => '',
            'description' => 'Visualización del número y perfiles dei participantes',
            'icon' => 'heroicon-o-user-group',
            'color' => 'primary',
        ],
        'people_joined' => [
            'label' => ':count persona inscrita|:count personas inscritas',
            'placeholder' => '',
            'tooltip' => 'Número total de personas que han confirmado su asistencia',
            'helper_text' => '',
            'description' => 'Contador de usuarios registrados para el evento',
            'icon' => 'heroicon-o-check-circle',
            'color' => 'success',
        ],
        'topics' => [
            'label' => 'Temas tratados',
            'placeholder' => '',
            'tooltip' => 'Temas principales del evento',
            'helper_text' => '',
            'description' => 'Lista de temas o charlas programadas',
            'icon' => 'heroicon-o-hashtag',
            'color' => 'primary',
        ],
        'spots_available' => [
            'label' => 'Plazas disponibles',
            'placeholder' => '',
            'tooltip' => 'Número de plazas libres para el registro',
            'helper_text' => '',
            'description' => 'Capacidad restante del evento',
            'icon' => 'heroicon-o-user-plus',
            'color' => 'warning',
        ],
        'free_entry' => [
            'label' => 'Entrada gratuita',
            'placeholder' => '',
            'tooltip' => 'Indica si el evento no tiene coste de entrada',
            'helper_text' => '',
            'description' => 'Información sobre la gratuidad del evento',
            'icon' => 'heroicon-o-ticket',
            'color' => 'success',
        ],
        'name' => [
            'label' => 'Nombre',
            'placeholder' => 'Tu nombre completo',
            'tooltip' => 'Ingresa tu nombre completo',
            'helper_text' => '',
            'description' => 'Nombre del asistente al evento',
            'icon' => 'heroicon-o-user',
            'color' => 'primary',
        ],
        'email' => [
            'label' => 'Email',
            'placeholder' => 'tu@email.com',
            'tooltip' => 'Ingresa tu dirección de correo',
            'helper_text' => '',
            'description' => 'Correo de contacto para la confirmación de la reserva',
            'icon' => 'heroicon-o-envelope',
            'color' => 'primary',
        ],
        'attendance_mode' => [
            'label' => 'Modalidad del evento',
        ],
        'event_details' => [
            'label' => 'Detalles del evento',
        ],
        'organizer' => [
            'label' => 'Organizado por',
        ],
        'registration_opens_at' => [
            'label' => 'Inscripciones abiertas desde',
        ],
        'audience' => [
            'label' => 'Público',
        ],
        'typical_age_range' => [
            'label' => 'Franja de edad',
        ],
    ],
    'actions' => [
        'browse_events' => [
            'label' => 'Descubre los próximos meetups',
        ],
        'share_event' => [
            'label' => 'Compartir evento',
            'placeholder' => 'Haz clic para compartir',
            'tooltip' => 'Comparte este evento en redes sociales o mediante un enlace',
            'helper_text' => '',
            'description' => 'Inicia el proceso de compartir el evento',
            'icon' => 'heroicon-o-share',
            'color' => 'primary',
        ],
        'view_map' => [
            'label' => 'Ver en el mapa',
            'placeholder' => '',
            'tooltip' => 'Abrir la ubicación en Google Maps',
            'helper_text' => '',
            'description' => 'Muestra las coordenadas del evento en el mapa interactivo',
            'icon' => 'heroicon-o-map',
            'color' => 'primary',
        ],
        'rsvp_now' => [
            'label' => 'Inscríbete ahora',
            'placeholder' => '',
            'tooltip' => 'Reserva tu plaza para el evento',
            'helper_text' => '',
            'description' => 'Realiza el registro formal para el evento',
            'icon' => 'heroicon-o-hand-raised',
            'color' => 'success',
        ],
        'sign_in_to_rsvp' => [
            'label' => 'Inicia sesión para inscribirte',
            'placeholder' => '',
            'tooltip' => 'Inicia sesión para poder reservar',
            'helper_text' => '',
            'description' => 'Redirige a la página de inicio de sesión para el registro RSVP',
            'icon' => 'heroicon-o-arrow-right-on-rectangle',
            'color' => 'primary',
        ],
        'back_to_events' => [
            'label' => 'Volver a eventos',
            'placeholder' => '',
            'tooltip' => 'Regresar a la lista completa de eventos',
            'helper_text' => '',
            'description' => 'Navega de vuelta a la página principal de meetups',
            'icon' => 'heroicon-o-arrow-left',
            'color' => 'secondary',
        ],
        'confirm_booking' => [
            'label' => 'Confirmar reserva',
            'placeholder' => '',
            'tooltip' => 'Confirma tu plaza en el evento',
            'helper_text' => '',
            'description' => 'Finaliza la reserva del evento',
            'icon' => 'heroicon-o-check',
            'color' => 'success',
        ],
        'cancel' => [
            'label' => 'Cancelar',
            'placeholder' => '',
            'tooltip' => 'Cancelar y cerrar este diálogo',
            'helper_text' => '',
            'description' => 'Cancela la operación actual',
            'icon' => 'heroicon-o-x-mark',
            'color' => 'secondary',
        ],
    ],
    'status' => [
        'upcoming' => [
            'label' => 'Próximo',
        ],
        'ongoing' => [
            'label' => 'En curso',
        ],
        'past' => [
            'label' => 'Evento pasado',
        ],
    ],
    'not_found' => [
        'label' => 'Evento no encontrado',
    ],
    'not_found_description' => [
        'label' => 'Lo sentimos, el evento que buscas no existe o ha sido eliminado.',
    ],
    'messages' => [
        'no_registrations' => [
            'label' => 'Todavía no te has inscrito en ningún evento',
        ],
        'date_tba' => [
            'label' => 'Fecha por confirmar',
        ],
        'spots_filling_fast' => [
            'label' => '¡Plazas agotándose!',
            'description' => 'Aviso cuando la capacidad del evento está casi agotada',
        ],
        'no_events_found' => [
            'label' => 'No se encontraron eventos',
            'description' => 'Se muestra cuando no hay eventos disponibles',
        ],
        'check_back_later' => [
            'label' => 'Vuelve más tarde para próximos eventos.',
            'description' => 'Invitación a regresar cuando haya más eventos disponibles',
        ],
        'location_tba' => [
            'label' => 'Ubicación por confirmar',
            'description' => 'Se muestra cuando la ubicación del evento no ha sido anunciada',
        ],
        'no_one_joined_yet' => [
            'label' => 'Por ahora no hay asistentes confirmados',
        ],
        'be_the_first_to_join' => [
            'label' => 'Puedes ser la primera o el primero en reservar tu plaza.',
        ],
        'registration_open_soon' => [
            'label' => 'Inscripción en línea próximamente',
        ],
        'sold_out' => [
            'label' => 'Las plazas para este evento están agotadas.',
        ],
        'spots_available_regular' => [
            'label' => 'Todavía quedan muchas plazas disponibles',
        ],
    ],
];
