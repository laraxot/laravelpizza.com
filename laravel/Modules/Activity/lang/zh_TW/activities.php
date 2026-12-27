<?php

declare(strict_types=1);

return [
    'breadcrumb' => '歷史記錄',
    'title' => '歷史記錄：:record',
    'default_datetime_format' => 'Y-m-d H:i:s',
    'table' => [
        'field' => '欄位',
        'old' => '舊值',
        'new' => '新值',
        'restore' => '還原',
    ],
    'events' => [
        'updated' => '已更新',
        'created' => '已建立',
        'deleted' => '已刪除',
        'restored' => '已還原',
        'restore_successful' => '還原成功',
        'restore_failed' => '還原失敗',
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
            'label' => '批次',
        ],
        'causer' => [
            'label' => '執行者',
        ],
        'causer_id' => [
            'label' => '執行者 ID',
        ],
        'causer_type' => [
            'label' => '執行者類型',
        ],
        'description' => [
            'label' => '描述',
        ],
        'event' => [
            'label' => '事件',
        ],
        'log_name' => [
            'label' => '日誌',
        ],
        'properties' => [
            'label' => '記錄的值',
        ],
        'subject' => [
            'label' => '記錄',
        ],
        'subject_id' => [
            'label' => '記錄 ID',
        ],
        'subject_type' => [
            'label' => '記錄類型',
        ],
    ],
];
