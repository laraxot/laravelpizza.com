<?php

declare(strict_types=1);

// Modulo sponsor (SponsorResource/Schemas/SponsorForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Спонсор',
        ],
        'contact' => [
            'heading' => 'Контактное лицо',
        ],
        'logo' => [
            'heading' => 'Логотип',
        ],
        'visibility' => [
            'heading' => 'Видимость',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Название',
        ],
        'description' => [
            'label' => 'Описание',
            'helper_text' => 'Одно-два предложения: кто они и почему поддерживают митапы.',
        ],
        'contact_name' => [
            'label' => 'Имя контактного лица',
        ],
        'contact_email' => [
            'label' => 'Эл. почта контактного лица',
            'helper_text' => 'Видна только организаторам.',
        ],
        'logo' => [
            'label' => 'Логотип',
            'helper_text' => 'PNG или WebP на прозрачном фоне, горизонтальный, до 2 МБ.',
        ],
        'level' => [
            'label' => 'Уровень',
            'helper_text' => 'Определяет размер и порядок на странице события.',
            'options' => [
                'platinum' => 'Платина',
                'gold' => 'Золото',
                'silver' => 'Серебро',
                'bronze' => 'Бронза',
                'community' => 'Сообщество',
            ],
        ],
        'order' => [
            'label' => 'Порядок',
            'helper_text' => 'Меньшее число — показывается раньше в пределах уровня.',
        ],
    ],
];
