<?php

declare(strict_types=1);

return [
    'breadcrumb' => 'Riwayat',
    'title' => 'Riwayat :record',
    'default_datetime_format' => 'd/m/Y H:i:s',
    'table' => [
        'field' => 'Bagian',
        'old' => 'Sebelum',
        'new' => 'Sesudah',
        'restore' => 'Pulihkan',
    ],
    'events' => [
        'updated' => 'Terbarui',
        'created' => 'Terbuat',
        'deleted' => 'Terhapus',
        'restored' => 'Terpulihkan',
        'restore_successful' => 'Sukses memulihkan',
        'restore_failed' => 'Gagal memulihkan',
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
            'label' => 'Batch',
        ],
        'causer' => [
            'label' => 'Pelaku',
        ],
        'causer_id' => [
            'label' => 'ID pelaku',
        ],
        'causer_type' => [
            'label' => 'Jenis pelaku',
        ],
        'description' => [
            'label' => 'Deskripsi',
        ],
        'event' => [
            'label' => 'Peristiwa',
        ],
        'log_name' => [
            'label' => 'Log',
        ],
        'properties' => [
            'label' => 'Nilai tercatat',
        ],
        'subject' => [
            'label' => 'Rekaman',
        ],
        'subject_id' => [
            'label' => 'ID rekaman',
        ],
        'subject_type' => [
            'label' => 'Jenis rekaman',
        ],
    ],
];
