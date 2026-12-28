<?php

declare(strict_types=1);

return [
    'navigation' => ['label' => 'Post social', 'plural_label' => 'Post social', 'group' => 'Promozione', 'icon' => 'heroicon-o-megaphone', 'sort' => 10],
    'label' => 'Post social',
    'plural_label' => 'Post social',
    'published' => 'Post pubblicato',
    'status' => ['draft' => 'Bozza', 'published' => 'Pubblicato', 'failed' => 'Non riuscito'],
    'fields' => [
        'channel' => ['label' => 'Canale'],
        'text' => ['label' => 'Testo', 'helper_text' => 'Il link viene aggiunto in fondo se non c\'e\' gia\'.'],
        'url' => ['label' => 'Link'],
        'status' => ['label' => 'Stato'],
        'created_at' => ['label' => 'Creato il'],
        'value' => ['label' => 'Valore'],
    ],
    'actions' => [
        'edit' => ['label' => 'Correggi'],
        'publish' => ['label' => 'Pubblica su Telegram', 'modal_heading' => 'Pubblicare questo post?'],
        'share' => ['label' => 'Apri nel social'],
        'mark_published' => ['label' => 'Segna pubblicato'],
        'delete' => ['label' => 'Scarta'],
        'more' => ['label' => 'Altro'],
        'applyFilters' => ['label' => 'Applica filtri'],
        'resetFilters' => ['label' => 'Reimposta'],
        'openFilters' => ['label' => 'Filtri'],
        'applyTableColumnManager' => ['label' => 'Applica'],
        'openColumnManager' => ['label' => 'Colonne'],
        'resetColumnManager' => ['label' => 'Reimposta colonne'],
        'reorderRecords' => ['label' => 'Riordina'],
        'profile' => ['label' => 'Profilo'],
        'logout' => ['label' => 'Esci'],
        'layout' => ['label' => 'Cambia vista'],
    ],
    'filters' => ['status' => ['label' => 'Stato']],
];
