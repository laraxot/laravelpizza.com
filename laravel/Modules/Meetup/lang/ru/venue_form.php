<?php

declare(strict_types=1);

// Modulo sede (VenueResource/Schemas/VenueForm), usato anche dal form evento.
return [
    'sections' => [
        'details' => [
            'heading' => 'Площадка',
        ],
        'address' => [
            'heading' => 'Адрес',
        ],
        'map' => [
            'heading' => 'Карта',
            'description' => 'Координаты для карты и поисковиков: обе или ни одной.',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Название',
            'helper_text' => 'Название заведения или зала.',
        ],
        'capacity' => [
            'label' => 'Вместимость',
            'helper_text' => 'Максимальное число людей.',
        ],
        'phone' => [
            'label' => 'Телефон',
        ],
        'description' => [
            'label' => 'Как добраться',
            'helper_text' => 'Этаж, домофон, парковка, общественный транспорт…',
        ],
        'address' => [
            'label' => 'Улица и дом',
            'placeholder' => 'ул. Тверская, 1',
        ],
        'city' => [
            'label' => 'Город',
        ],
        'country' => [
            'label' => 'Страна',
        ],
        'latitude' => [
            'label' => 'Широта',
            'helper_text' => 'В Google Maps: правый клик по точке, затем клик по координатам.',
        ],
        'longitude' => [
            'label' => 'Долгота',
            'helper_text' => 'Напр. 9.1900',
        ],
    ],
];
