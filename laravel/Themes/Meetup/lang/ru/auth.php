<?php

declare(strict_types=1);

return [
    'login' => [
        'title' => 'С возвращением в Laravel Pizza Meetups!',
        'subtitle' => 'Войдите, чтобы записываться на митапы и управлять регистрациями.',
        'page_title' => 'Вход',
    ],
    'logout' => [
        'in_progress' => 'Выход из аккаунта…',
    ],
    'password' => [
        'request' => [
            'title' => 'Забыли пароль?',
            'subtitle' => 'Введите email вашего аккаунта, и мы пришлём ссылку для нового пароля.',
            'email' => 'Email',
            'submit' => 'Отправить ссылку',
            'back_to_login' => 'Вернуться ко входу',
        ],
        'reset' => [
            'title' => 'Новый пароль',
            'subtitle' => 'Не менее :min символов, с заглавными и строчными буквами, цифрой и символом. После сохранения вы сразу войдёте.',
            'email' => 'Email',
            'password' => 'Новый пароль',
            'password_confirmation' => 'Повторите новый пароль',
            'submit' => 'Сохранить пароль',
        ],
        'confirm' => [
            'title' => 'Подтвердите пароль',
            'subtitle' => 'Защищённый раздел: введите пароль ещё раз.',
            'password' => 'Пароль',
            'submit' => 'Подтвердить',
            'forgot' => 'Забыли пароль?',
        ],
    ],
    'verify' => [
        'title' => 'Проверьте почту',
        'subtitle' => 'Мы отправили ссылку для подтверждения вашего email.',
        'resent' => 'Мы отправили новую ссылку для подтверждения.',
        'resend' => 'Не пришло? Отправить ещё раз',
        'logout' => 'Выйти',
    ],
    'register' => [
        // Vantaggi accanto al modulo di registrazione (prima in gdpr::register, tolti dal modulo condiviso)
        'benefits' => [
            'heading' => 'Зачем регистрироваться',
            'community' => ['title' => 'Присоединяйтесь к сообществу', 'cta' => 'Бесплатная регистрация на все митапы'],
            'tutorials' => ['title' => 'Доклады и воркшопы', 'cta' => 'Учитесь у тех, кто работает с Laravel каждый день'],
            'networking' => ['title' => 'Нетворкинг', 'cta' => 'Знакомьтесь с другими разработчиками за пиццей'],
        ],
    ],
];
