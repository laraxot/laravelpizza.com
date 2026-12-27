<?php

declare(strict_types=1);

return [
    'values' => [
        'discovered' => [
            'label' => 'Trovato',
            'color' => 'gray',
            'icon' => 'heroicon-o-magnifying-glass',
            'description' => 'Azienda importata da una fonte pubblica',
        ],
        'researched' => [
            'label' => 'Analizzato',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-magnifying-glass',
            'description' => 'Pagina pubblica esaminata, segnali registrati',
        ],
        'qualified' => [
            'label' => 'Qualificato',
            'color' => 'info',
            'icon' => 'heroicon-o-check-badge',
            'description' => 'Un operatore ha confermato che rientra nel cliente ideale',
        ],
        'contacted' => [
            'label' => 'Contattato',
            'color' => 'info',
            'icon' => 'heroicon-o-paper-airplane',
            'description' => 'Primo messaggio approvato e registrato',
        ],
        'replied' => [
            'label' => 'Ha risposto',
            'color' => 'primary',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Ha risposto: tocca a noi',
        ],
        'meeting' => [
            'label' => 'Incontro fissato',
            'color' => 'primary',
            'icon' => 'heroicon-o-calendar-days',
            'description' => 'Chiamata o incontro in calendario',
        ],
        'proposal' => [
            'label' => 'Proposta inviata',
            'color' => 'warning',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Offerta con prezzi inviata',
        ],
        'contract_sent' => [
            'label' => 'Contratto inviato',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'In attesa di firma',
        ],
        'won' => [
            'label' => 'Cliente acquisito',
            'color' => 'success',
            'icon' => 'heroicon-o-trophy',
            'description' => 'Contratto firmato',
        ],
        'lost' => [
            'label' => 'Perso',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Non se ne fa nulla (motivo obbligatorio)',
        ],
        'rejected' => [
            'label' => 'Escluso',
            'color' => 'gray',
            'icon' => 'heroicon-o-no-symbol',
            'description' => 'Escluso o da non contattare',
        ],
    ],
];
