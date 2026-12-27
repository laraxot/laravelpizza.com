<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Pages;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Modules\AI\Datas\AIConfigData;
use Modules\AI\Enums\AiProviderEnum;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di AI: modelli OpenAI, parametri di generazione, endpoint API.
 *
 * La chiave API OpenAI resta in `.env` (services.openai.api_key): non è un'impostazione
 * del form, è un segreto di infrastruttura.
 *
 * @see AIConfigData
 */
class SettingPage extends BaseSettingPage
{
    /**
     * @return array<string, Field>
     */
    protected function getFormSchema(): array
    {
        return [
            // nome libero: dipende dall'endpoint configurato in openai_base_url (OpenAI, OpenRouter, Groq...)
            'chat_model' => TextInput::make('chat_model')
                ->required()
                ->maxLength(120),

            'chat_temperature' => TextInput::make('chat_temperature')
                ->numeric()
                ->minValue(0.0)
                ->maxValue(2.0)
                ->step(0.1)
                ->required(),

            'timeout' => TextInput::make('timeout')
                ->numeric()
                ->integer()
                ->minValue(5)
                ->maxValue(300)
                ->required(),

            'retry_attempts' => TextInput::make('retry_attempts')
                ->numeric()
                ->integer()
                ->minValue(1)
                ->maxValue(10)
                ->required(),

            'openai_base_url' => TextInput::make('openai_base_url')
                ->url()
                ->required(),

            // Immagini e assistente: OpenRouter e Groq, solo modelli gratuiti se free_models_only.
            'free_models_only' => Toggle::make('free_models_only'),

            'vision_providers' => TagsInput::make('vision_providers')
                ->suggestions(array_map(static fn (AiProviderEnum $case): string => $case->value, AiProviderEnum::cases()))
                ->reorderable(),

            'vision_models' => KeyValue::make('vision_models'),

            'vision_timeout' => TextInput::make('vision_timeout')
                ->numeric()
                ->integer()
                ->minValue(10)
                ->maxValue(600)
                ->required(),

            'image_model' => TextInput::make('image_model'),

            'assistant_providers' => TagsInput::make('assistant_providers')
                ->suggestions(array_map(static fn (AiProviderEnum $case): string => $case->value, AiProviderEnum::cases()))
                ->reorderable(),

            'assistant_models' => KeyValue::make('assistant_models'),

            'assistant_timeout' => TextInput::make('assistant_timeout')
                ->numeric()
                ->integer()
                ->minValue(5)
                ->maxValue(120)
                ->required(),
        ];
    }
}
