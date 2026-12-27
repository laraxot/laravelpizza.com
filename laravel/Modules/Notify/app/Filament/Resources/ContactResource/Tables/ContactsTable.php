<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\ContactResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Modules\Notify\Models\Contact;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Contatti per le notifiche: recapito (tipo e valore), persona, verifica. Prima i filtri "attivi/inattivi" usavano una
 * colonna `active` che la tabella non ha (errore SQL appena applicati).
 *
 * @see Modules/Notify/docs/admin-panel-pages.md
 */
class ContactsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Contact>
     */
    protected static string $model = Contact::class;

    /**
     * @return array<string, BaseFilter>
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function getTableFilters(): array
    {
        return [
            'contact_type' => SelectFilter::make('contact_type')
                ->options(static fn (): array => self::distinctTypes()),
            'verified_at' => TernaryFilter::make('verified_at')->nullable(),
        ];
    }

    /**
     * @return array<string, Column>
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true),
            'value' => TextColumn::make('value')->searchable()->sortable()->copyable()->weight('medium')->wrap(),
            'contact_type' => TextColumn::make('contact_type')->badge()->color('gray')->sortable(),
            'first_name' => TextColumn::make('first_name')->searchable()->sortable()->placeholder('—'),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable()->placeholder('—'),
            'verified_at' => TextColumn::make('verified_at')->dateTime()->sortable()->placeholder('—'),
            'user_id' => TextColumn::make('user_id')->toggleable(isToggledHiddenByDefault: true),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function distinctTypes(): array
    {
        /** @var array<string, string> $types */
        $types = Contact::query()->whereNotNull('contact_type')->distinct()->orderBy('contact_type')->pluck('contact_type', 'contact_type')->all();

        return $types;
    }
}
