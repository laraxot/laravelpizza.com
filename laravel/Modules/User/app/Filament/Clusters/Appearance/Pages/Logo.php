<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Appearance\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Modules\UI\Filament\Components\SafeImageUpload;
use Modules\User\Filament\Clusters\Appearance;
use Modules\Xot\Filament\Pages\XotBasePage;

/**
 * @property Schema $form
 */
class Logo extends XotBasePage
{
    /** @var array<string, mixed>|null */
    public ?array $logoData = [];

    protected string $view = 'user::filament.clusters.appearance.pages.logo';

    protected static ?string $cluster = Appearance::class;

    protected static ?int $navigationSort = 1;

    public function mount(): void
    {
        $this->fillForms();
    }

    // protected function getForms(): array
    // {
    //    return [
    //        'editLogoForm',
    //    ];
    // }

    /**
     * @see Modules/UI/docs/media-upload.md
     */
    public function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Forms\Components\Section::make('Profile Information')
                // ->description('Update your account\'s profile information and email address.')
                // ->schema([
                SafeImageUpload::make('logo'),
                SafeImageUpload::make('logo_dark'),
                TextInput::make('logo_height')->numeric()->default(32),
                // ])->columns(2),
            ])
            ->columns(2)
            // ->model($this->getUser())
            ->statePath('logoData');
    }

    /**
     * Persistenza non ancora implementata: meglio un errore esplicito che un falso salvataggio.
     * Da completare salvando `$this->form->getState()` (vedi Pages\Password + SaveTenantConfigAction).
     */
    public function updateLogo(): void
    {
        throw new \LogicException('Logo::updateLogo() non implementato');
    }

    protected function fillForms(): void
    {
        // $data = $this->getUser()->attributesToArray();
        $data = [];

        $this->form->fill($data);
    }

    /**
     * @return array<Action>
     */
    protected function getUpdateLogoFormActions(): array
    {
        return [
            Action::make('updateLogoAction')->submit('editLogoForm'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        return $record;
    }
}
