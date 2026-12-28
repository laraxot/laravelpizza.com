<?php

declare(strict_types=1);

// Modulo Contatti (Http/Livewire/ContactForm) e mail agli organizzatori.
return [
    'fields' => [
        'name' => 'Имя',
        'email' => 'Email',
        'message' => 'Сообщение',
        'privacy' => 'согласие на обработку данных',
    ],
    'privacy_html' => 'Я прочитал(а) <a href=":url" class="underline text-red-700 dark:text-red-400" target="_blank" rel="noopener">политику конфиденциальности</a> и согласен(на), чтобы мои данные использовались только для ответа мне.',
    'submit' => 'Отправить сообщение',
    'throttle' => 'Слишком много сообщений подряд: попробуйте снова через :minutes мин.',
    'sent' => [
        'title' => 'Сообщение отправлено, спасибо!',
        'body' => 'Мы ответим на указанный вами адрес.',
    ],
    'mail' => [
        'subject' => 'Новое сообщение с сайта: :name',
        'from' => 'От: :name <:email>',
        'language' => 'Язык сайта: :locale',
    ],
];
