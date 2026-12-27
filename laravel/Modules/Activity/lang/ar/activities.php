<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'سجل عمليات',
    'title' => 'سجل عمليات :record',
    'default_datetime_format' => 'Y-m-d, H:i:s',
    'table' => [
        'field' => 'الحقل',
        'old' => 'سابقاً',
        'new' => 'حالياً',
        'restore' => 'أسترجاع',
    ],
    'events' => [
        'updated' => 'تحديث',
        'created' => 'إنشاء',
        'deleted' => 'حذف',
        'restored' => 'استعادة',
        'restore_successful' => 'تم الاسترجاع بنجاح',
        'restore_failed' => 'فشل الاستراجع',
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
            'label' => 'الدفعة',
        ],
        'causer' => [
            'label' => 'المنفذ',
        ],
        'causer_id' => [
            'label' => 'معرّف المنفذ',
        ],
        'causer_type' => [
            'label' => 'نوع المنفذ',
        ],
        'description' => [
            'label' => 'الوصف',
        ],
        'event' => [
            'label' => 'الحدث',
        ],
        'log_name' => [
            'label' => 'السجل',
        ],
        'properties' => [
            'label' => 'القيم المسجلة',
        ],
        'subject' => [
            'label' => 'السجل',
        ],
        'subject_id' => [
            'label' => 'معرّف السجل',
        ],
        'subject_type' => [
            'label' => 'نوع السجل',
        ],
    ],
];
