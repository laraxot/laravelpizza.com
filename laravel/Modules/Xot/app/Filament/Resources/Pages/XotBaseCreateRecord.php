<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Resources\Pages\CreateRecord as FilamentCreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Filament\Links\RecordAnchor;
use Modules\Xot\Filament\Resources\XotBaseResource;

abstract class XotBaseCreateRecord extends FilamentCreateRecord
{
    /**
     * Titolo con il genere giusto («Nuova pagina») dal file di lingua della risorsa; altrimenti quello di Filament
     * («Nuovo :label», che dava «Nuovo Pagina» e «Nuovo Page Content»).
     *
     * @see Modules/Xot/docs/back-office-internal-pages.md
     */
    #[\Override]
    public function getTitle(): string|Htmlable
    {
        $resource = static::getResource();
        $label = is_subclass_of($resource, XotBaseResource::class) ? $resource::getCreateLabel() : null;

        return $label ?? parent::getTitle();
    }

    protected function getRecordReturnUrl(string $fallback): string
    {
        $record = $this->getRecord();
        $returnTo = request()->query(RecordAnchor::RETURN_TO_PARAMETER);
        $returnTo = is_string($returnTo) ? $returnTo : RecordAnchor::previousWithinResource($this->previousUrl, static::getResource()::getUrl('index'));

        if (! $record instanceof Model || (! is_int($record->getKey()) && ! is_string($record->getKey()))) {
            return $fallback;
        }

        $returnTo = RecordAnchor::resolveReturnTo($returnTo, $record->getKey());

        return $returnTo ?? $fallback;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getRecordReturnUrl(parent::getRedirectUrl());
    }

    /**
     * Get default form data.
     *
     * @return array<string, mixed>
     */
    protected function getDefaultFormData(): array
    {
        return [];
    }
}
