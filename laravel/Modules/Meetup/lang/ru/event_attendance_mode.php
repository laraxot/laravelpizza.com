<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait (getLabel/getColor/getIcon): values.<case>.<label|color|icon>
return [
    'values' => [
        'OfflineEventAttendanceMode' => [
            'label' => 'Очно',
            'color' => 'primary',
            'icon' => 'heroicon-o-map-pin',
        ],
        'OnlineEventAttendanceMode' => [
            'label' => 'Онлайн',
            'color' => 'success',
            'icon' => 'heroicon-o-computer-desktop',
        ],
        'MixedEventAttendanceMode' => [
            'label' => 'Смешанный формат',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
    ],
];
