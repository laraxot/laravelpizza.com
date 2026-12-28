<?php

declare(strict_types=1);

namespace Modules\Rating\Filament\Resources\RatingResource\Pages;

use Filament\Actions\DeleteAction;
use Modules\Rating\Filament\Resources\RatingResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Spatie\SchemalessAttributes\SchemalessAttributes;

/**
 * Modifica di un criterio. Il form mostra solo alcune chiavi di `extra_attributes` (es. anno, type): al salvataggio
 * si uniscono a quelle gia' salvate (peso, kind, source_field, converted_in…), altrimenti il JSON verrebbe
 * sostituito e il criterio perderebbe peso e punteggio nella compilazione.
 *
 * @see Modules/Rating/docs/adr/0007-form-extra-attributes-si-uniscono.md
 */
abstract class BaseEditRating extends XotBaseEditRecord
{
    protected static string $resource = RatingResource::class;

    protected function getActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $saved = $this->getRecord()->getAttribute('extra_attributes');
        if (is_array($data['extra_attributes'] ?? null) && $saved instanceof SchemalessAttributes) {
            $data['extra_attributes'] = array_replace($saved->all(), $data['extra_attributes']);
        }

        return $data;
    }
}
