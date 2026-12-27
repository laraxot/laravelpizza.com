<?php

declare(strict_types=1);

// Modulo relatore (PerformerResource/Schemas/PerformerForm), usato anche dal form evento.
return [
    'sections' => [
        'profile' => [
            'heading' => 'Профиль',
        ],
        'links' => [
            'heading' => 'Ссылки',
        ],
        'photo' => [
            'heading' => 'Фото',
        ],
        'contact' => [
            'heading' => 'Личный контакт',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Имя и фамилия',
        ],
        'type' => [
            'label' => 'Роль',
            'helper_text' => 'Как человек указан в программе события.',
            'options' => [
                'speaker' => 'Спикер',
                'host' => 'Ведущий',
                'moderator' => 'Модератор',
            ],
        ],
        'company' => [
            'label' => 'Компания',
            'placeholder' => 'Где работает',
        ],
        'bio' => [
            'label' => 'Биография',
            'helper_text' => 'Две-три строки о том, кто это и о чём рассказывает (до 2000 символов).',
        ],
        'github' => [
            'label' => 'GitHub',
            'helper_text' => 'Только имя пользователя.',
        ],
        'twitter' => [
            'label' => 'X / Twitter',
            'helper_text' => 'Только имя пользователя, без @.',
        ],
        'photo' => [
            'label' => 'Фото',
            'helper_text' => 'JPG, PNG или WebP, до 2 МБ. Лучше квадратное: оно обрезается по кругу.',
        ],
        'email' => [
            'label' => 'Эл. почта',
            'helper_text' => 'Видна только организаторам.',
        ],
    ],
];
