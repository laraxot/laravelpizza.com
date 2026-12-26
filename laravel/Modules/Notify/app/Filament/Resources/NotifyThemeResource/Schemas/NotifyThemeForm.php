<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotifyThemeResource\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class NotifyThemeForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     *
     * @see Modules/UI/docs/media-upload.md
     */
    public function getFormSchema(): array
    {
        return [
            'lang' => Select::make('lang')->options(fn (): array => self::fieldOptions('lang')),
            'type' => Select::make('type')->options(fn (): array => self::fieldOptions('type')),
            'post_type' => Select::make('post_type')->options(fn (): array => self::fieldOptions('post_type')),
            'post_id' => TextInput::make('post_id'),
            'subject' => TextInput::make('subject'),
            'from' => TextInput::make('from'),
            'from_email' => TextInput::make('from_email'),
            'logo' => SafeImageUpload::apply(SpatieMediaLibraryFileUpload::make('logo_src'))
                ->openable()
                ->downloadable()
                ->columnSpanFull()
                ->disk('uploads')
                ->directory('photos')
                ->preserveFilenames(),
            'logo_width' => TextInput::make('logo_width'),
            'logo_height' => TextInput::make('logo_height'),
            'theme' => Select::make('theme')
                ->options([
                    'empty' => 'empty',
                    'ark' => 'ark',
                    'minty' => 'minty',
                    'sunny' => 'sunny',
                    'widgets' => 'widgets'])
                ->default('empty'),
            'body' => Textarea::make('body')->columnSpanFull(),
            'body_html' => RichEditor::make('body_html')->columnSpanFull()];
    }

    /**
     * @return array<string, string>
     */
    public static function fieldOptions(string $field): array
    {
        return match ($field) {
            'lang' => [
                'it' => 'Italiano',
                'en' => 'English'],
            'type' => [
                'email' => 'Email',
                'sms' => 'SMS',
                'push' => 'Push Notification'],
            'post_type' => [
                'page' => 'Page',
                'post' => 'Post',
                'product' => 'Product'],
            default => [],
        };
    }
}
