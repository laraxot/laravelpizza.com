<?php

declare(strict_types=1);

return [
    'adm_home' => '01',
    'enable_ads' => '1',
    'main_module' => 'TechPlanner',
    'primary_lang' => 'it',
    'pub_theme' => 'Meetup',
    'search_action' => 'it/videos',
    'show_trans_key' => false,
    'disable_admin_dynamic_route' => true,
    'disable_frontend_dynamic_route' => false,
    'register_adm_theme' => false,
    'register_pub_theme' => true,
    // Niente chiavi di traduzione scritte a runtime navigando i pannelli: le etichette mancanti restano quelle
    // di Filament e il repository non cambia. Per raccogliere le chiavi mancanti in locale: true, poi rimetterlo.
    // Regola e ordine di precedenza: Modules/Xot/docs/auto-label-write.md
    'auto_label' => [
        'write' => false,
    ],
];
