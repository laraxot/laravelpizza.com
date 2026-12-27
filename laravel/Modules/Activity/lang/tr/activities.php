<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Geçmiş',
    'title' => ':record Geçmişi',
    'default_datetime_format' => 'd.m.Y, H:i:s',
    'table' => [
        'field' => 'Alan',
        'old' => 'Eski Değer',
        'new' => 'Yeni Değer',
        'restore' => 'Geri Yükle',
    ],
    'events' => [
        'updated' => 'Güncellendi',
        'created' => 'Oluşturuldu',
        'deleted' => 'Silindi',
        'restored' => 'Geri Yüklendi',
        'restore_successful' => 'Başarıyla Geri Yüklendi',
        'restore_failed' => 'Geri Yükleme Başarısız',
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'batch_uuid' => [
            'label' => 'Toplu işlem',
        ],
        'causer' => [
            'label' => 'Yapan',
        ],
        'causer_id' => [
            'label' => 'Yapan kimliği',
        ],
        'causer_type' => [
            'label' => 'Yapan türü',
        ],
        'description' => [
            'label' => 'Açıklama',
        ],
        'event' => [
            'label' => 'Olay',
        ],
        'log_name' => [
            'label' => 'Günlük',
        ],
        'properties' => [
            'label' => 'Kaydedilen değerler',
        ],
        'subject' => [
            'label' => 'Kayıt',
        ],
        'subject_id' => [
            'label' => 'Kayıt kimliği',
        ],
        'subject_type' => [
            'label' => 'Kayıt türü',
        ],
    ],
];
