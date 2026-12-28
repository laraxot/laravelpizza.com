<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationResource\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class NotificationForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'type' => TextInput::make('type')->required()->label('Notification Type'),
            'notifiable_type' => TextInput::make('notifiable_type')->required()->label('Notifiable Type'),
            'notifiable_id' => TextInput::make('notifiable_id')
                ->required()
                // UUID, non numero: con numeric() un id come "96e9…" diventava INF e la pagina rispondeva 500.
                ->maxLength(36)
                ->label('Notifiable ID'),
            'data' => Textarea::make('data')->label('Notification Data')->columnSpanFull(),
            'read_at' => DateTimePicker::make('read_at')->label('Read At')->nullable(),
            'created_by' => TextInput::make('created_by')->label('Created By')->disabled(),
            'updated_by' => TextInput::make('updated_by')->label('Updated By')->disabled()];
    }
}
