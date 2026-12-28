<?php

declare(strict_types=1);

// Chiavi lette da EnumTrait (getLabel/getColor/getIcon): values.<case>.<label|color|icon>
return [
    'values' => [
        'OfflineEventAttendanceMode' => [
            'label' => 'Presencial',
            'color' => 'primary',
            'icon' => 'heroicon-o-map-pin',
        ],
        'OnlineEventAttendanceMode' => [
            'label' => 'En línea',
            'color' => 'success',
            'icon' => 'heroicon-o-computer-desktop',
        ],
        'MixedEventAttendanceMode' => [
            'label' => 'Mixto',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrows-right-left',
        ],
    ],
];
