<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Clusters\Appearance\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Modules\Cms\Actions\SaveHeadernavConfigAction;
use Modules\Cms\Datas\HeadernavData;
use Modules\Cms\Filament\Clusters\Appearance;
use Modules\Tenant\Actions\Config\ResolveTenantConfigValueAction;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\Xot\Actions\Filament\Block\GetViewBlocksOptionsByTypeAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use Webmozart\Assert\Assert;

/**
 * Page class for managing header navigation appearance settings.
 *
 * Come Footer: niente `InteractsWithForms` di Filament 3, che sostituiva lo schema della pagina con un form senza
 * `statePath('data')` e riempiva le proprietà della classe (`$view` protetta → errore 500).
 *
 * @see Modules/Cms/docs/admin-panel-pages.md
 *
 * @property Schema $form
 */
class Headernav extends XotBasePage
{
    /**
     * @var HeadernavData the form data
     */
    public ?HeadernavData $headernavData = null;

    /**
     * Data for the form state.
     *
     * @var array<string, mixed>
     */
    public array $data = [];

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'cms::filament.clusters.appearance.pages.headernav';

    protected static ?string $cluster = Appearance::class;

    protected static ?int $navigationSort = 1;

    /**
     * Initialize the page and fill the form state.
     */
    public function mount(): void
    {
        $this->fillForms();
    }

    /**
     * Define the form schema.
     *
     * @see Modules/UI/docs/media-upload.md
     */
    public function schema(Schema $schema): Schema
    {
        $options = app(GetViewBlocksOptionsByTypeAction::class)->execute('headernav', false);

        return $schema
            ->components([
                ColorPicker::make('background_color')->label(trans_string('Background Color')),
                SafeImageUpload::make('background')->label(trans_string('Background Image')),
                ColorPicker::make('overlay_color')->label(trans_string('Overlay Color')),
                TextInput::make('overlay_opacity')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->label(trans_string('Overlay Opacity')),
                TextInput::make('class')->label(trans_string('CSS Class')),
                TextInput::make('style')->label(trans_string('Inline Style')),
                Select::make('view')->options($options)->label(trans_string('View Template')),
            ])
            ->columns(2)
            ->statePath('data');
    }

    /**
     * Update header navigation data and save it to the configuration.
     */
    public function updateData(): void
    {
        try {
            $data = HeadernavData::from($this->form->getState());

            app(SaveHeadernavConfigAction::class)->execute($data);

            Notification::make()
                ->title(trans_string('Saved successfully'))
                ->success()
                ->send();
        } catch (\Exception $exception) {
            Notification::make()
                ->title(trans_string('Error!'))
                ->danger()
                ->body($exception->getMessage())
                ->persistent()
                ->send();
        }
    }

    /**
     * Fill the form with initial data.
     */
    protected function fillForms(): void
    {
        $appearanceConfig = app(ResolveTenantConfigValueAction::class)->execute('appearance');
        Assert::isArray($appearanceConfig);

        $headernavConfig = Arr::get($appearanceConfig, 'headernav', []);
        Assert::isArray($headernavConfig);

        $this->headernavData = HeadernavData::from($headernavConfig);
        /** @var array<string, mixed> $form_fill */
        $form_fill = $this->headernavData->toArray();

        $this->form->fill($form_fill);
    }

    /**
     * Get form actions for updating the header navigation settings.
     *
     * @return array<Action>
     */
    protected function getUpdateFormActions(): array
    {
        return [
            Action::make('updateAction')->label(trans_string('Save Changes'))->submit('updateData'),
        ];
    }
}
