<?php

declare(strict_types=1);

return [
    'logout_in_progress' => 'Выход…',
    'email_verified' => 'Адрес почты подтверждён. Спасибо!',
    'password_reset_page' => [
        'title' => 'Сброс пароля',
        'intro' => 'Введите email аккаунта: мы отправим ссылку, чтобы задать новый пароль.',
        'return_to_login' => 'Вернуться ко входу',
        'email_label' => 'Адрес почты',
        'submit' => 'Отправить ссылку для сброса',
    ],
    'fields' => [
        'email' => [
            'label' => 'Email',
        ],
        'password' => [
            'label' => 'Пароль',
        ],
        'remember' => [
            'label' => 'Запомнить меня',
        ],
    ],
    'actions' => [
        'login' => [
            'label' => 'Войти',
            'error' => 'Неверные данные для входа',
            'throttle' => 'Слишком много попыток. Повторите через :seconds сек.',
        ],
        'authenticate' => [
            'label' => 'Войти',
        ],
        'showPassword' => [
            'label' => 'Показать пароль',
        ],
        'hidePassword' => [
            'label' => 'Скрыть пароль',
        ],
    ],
    'no_account' => 'Ещё нет аккаунта?',
    'register_now' => 'Зарегистрируйтесь',
    'forgot_password_text' => 'Забыли пароль?',
    'reset_it' => 'Сбросьте его',
    'messages' => [
        'throttle' => 'Слишком много попыток. Повторите через :seconds сек.',
        'general_error' => 'Произошла ошибка. Попробуйте позже.',
    ],
];
