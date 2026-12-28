<?php

declare(strict_types=1);

/*
 * Testi del design system "Forno e pomodoro" (story 7-10): prima schermata della home, card e copertine evento,
 * barra di iscrizione su mobile, interruttore del tema, pagine chi siamo e contatti.
 * Solo fatti veri: numeri e date arrivano dal database. @see Themes/Meetup/docs/design-system.md
 */
return [
    'theme' => [
        'toggle' => 'Tema scuro',
    ],
    'next' => [
        'registered' => 'Sei iscritto',
        'label' => 'Prossimo incontro',
        'save_seat' => 'Prenota il posto',
        'all_events' => 'Tutti gli eventi',
        'details' => 'Vedi i dettagli',
        'spots_of' => '{1} :left posto libero su :max|[0,*] :left posti liberi su :max',
        'spots_short' => '{1} :count posto libero|[0,*] :count posti liberi',
        'free' => 'Gratis',
        'full' => 'Posti esauriti',
        'few_left' => '{1} Ultimo posto|[2,*] Ultimi :count posti',
    ],
    'hero' => [
        'title' => 'Meetup Laravel gratuiti, con la pizza.',
        'lead' => 'Talk tecnici su Laravel, Filament e Livewire, domande e una serata insieme.',
    ],
    'empty' => [
        'title' => 'Nessun incontro in programma, per ora',
        'text' => 'Il prossimo lo annunciamo qui. Intanto guarda com\'è andato l\'ultimo, o proponi un talk.',
        'last_label' => 'Com\'è andato l\'ultimo',
        'past_events' => 'Eventi passati',
        'propose' => 'Proponi un talk',
    ],
    'upcoming' => [
        'title' => 'In programma',
    ],
    'evening' => [
        'title' => 'Com\'è una serata Laravel Pizza',
        'steps' => [
            'arrive' => [
                'title' => 'Arrivo e pizza',
                'text' => 'Ci si presenta, si prende una fetta e si trova posto.',
            ],
            'talks' => [
                'title' => 'I talk',
                'text' => 'Uno o più talk tecnici su Laravel, Filament e Livewire, con codice vero.',
            ],
            'questions' => [
                'title' => 'Domande e chiacchiere',
                'text' => 'Spazio per le domande e tempo per conoscersi.',
            ],
        ],
        'note' => 'Ti iscrivi gratis dal sito, ricevi la conferma via email e puoi liberare il posto quando vuoi.',
    ],
    'stats' => [
        'title' => 'Fin qui',
        'meetups' => '{1} incontro fatto|[0,*] incontri fatti',
        'registrations' => '{1} iscrizione|[0,*] iscrizioni',
        'cities' => '{1} città|[0,*] città',
    ],
    'propose' => [
        'title' => 'Proponi un talk o ospita un meetup',
        'text' => 'Cerchiamo speaker e sedi. Scrivici e ne parliamo.',
        'cta' => 'Scrivici',
    ],
    'cta' => [
        'title' => 'Prenota il posto al prossimo meetup',
        'text' => 'È gratis. Ti mandiamo la conferma via email e puoi liberare il posto quando vuoi.',
        'no_event_title' => 'Ti aspettiamo al prossimo meetup',
        'no_event_text' => 'Crea l\'account: quando apriamo le iscrizioni prenoti il posto in un clic.',
        'create_account' => 'Crea l\'account',
    ],
    'card' => [
        'details' => 'Dettagli',
    ],
    'event' => [
        'where' => 'Dove',
        'when' => 'Quando',
        'program' => 'Programma',
        'join_title' => 'Prenota il posto',
        'sticky_label' => 'Iscrizione all\'evento',
        'organized_by' => 'Organizzato da :name',
        'map' => 'Apri nella mappa',
        'roles' => [
            'speaker' => 'Relatore',
            'host' => 'Presentatore',
            'moderator' => 'Moderatore',
        ],
    ],
    'about' => [
        'hero_title' => 'Chi siamo',
        'hero_lead' => 'Una community di sviluppatori Laravel che si trova dal vivo, con la pizza al centro.',
        'story_title' => 'La nostra idea',
        'story' => "Laravel Pizza Meetups nasce da un'idea semplice: si impara meglio parlando con altre persone che usano gli stessi strumenti.\n\nOgni incontro ha uno o più talk tecnici, spazio per le domande e tempo per conoscersi. Ci si iscrive gratis dal sito, si riceve la conferma via email e si può liberare il posto quando si vuole.\n\nChe tu stia iniziando con Laravel o lo usi da anni, sei il benvenuto.",
        'values_title' => 'Quello che guida ogni incontro',
        'values' => [
            'community' => [
                'title' => 'Prima la community',
                'text' => 'Un ambiente accogliente per tutti: principianti ed esperti allo stesso tavolo.',
            ],
            'learning' => [
                'title' => 'Imparare insieme',
                'text' => 'Talk pratici, codice vero e domande senza imbarazzo.',
            ],
            'open_source' => [
                'title' => 'Open source',
                'text' => 'Usiamo e sosteniamo l\'ecosistema open source di Laravel, Filament e Livewire.',
            ],
        ],
    ],
    'contact' => [
        'hero_title' => 'Contatti',
        'hero_lead' => 'Una domanda, un talk da proporre o una sede per un meetup: scrivici.',
        'general_label' => 'Domande sugli eventi',
        'partners_label' => 'Sponsor e sedi',
        'form_title' => 'Scrivici un messaggio',
    ],
    'register' => [
        'title' => 'Crea l\'account',
        'lead' => 'Ti serve per prenotare i posti ai meetup e ritrovare i tuoi eventi.',
        'benefits' => [
            'seat' => 'Prenoti il posto agli incontri in un clic.',
            'email' => 'Ricevi la conferma e il promemoria via email.',
            'free' => 'È gratis e puoi cancellare l\'account quando vuoi.',
        ],
        'have_account' => 'Hai già un account?',
    ],
    'login' => [
        'title' => 'Accedi',
        'lead' => 'Per prenotare i posti e vedere i tuoi eventi.',
        'no_account' => 'Non hai un account?',
    ],
];
