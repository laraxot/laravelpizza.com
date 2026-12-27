<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Unit\Filament;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Modules\Meetup\Filament\Resources\EventResource\Schemas\EventForm;
use Modules\Meetup\Tests\TestCase;
use Modules\UI\Filament\Components\SafeImageUpload;

uses(TestCase::class);

/*
 * Copertina dell'evento e upload di immagini dei pannelli: solo JPEG, PNG e WebP, con limite di dimensione.
 * `image()` di Filament accetta `image/*`, SVG compreso (XSS memorizzato da /storage/events/*.svg). Audit #608, voce #3.
 * Docs: Modules/UI/docs/media-upload.md
 */

test('the event cover accepts only jpeg, png and webp with a size limit', function (): void {
    // Modulo a due colonne (story 7-11): la copertina sta nella sezione "details" della colonna principale.
    $main = app(EventForm::class)->getFormSchema()['main'];
    $section = collect($main->getDefaultChildComponents())->first(static fn ($component): bool => $component instanceof Section);
    expect($section)->toBeInstanceOf(Section::class);

    $cover = collect($section->getDefaultChildComponents())
        ->first(static fn ($component): bool => $component instanceof FileUpload && $component->getName() === 'cover_image');

    expect($cover)->toBeInstanceOf(FileUpload::class)
        ->and($cover->getAcceptedFileTypes())->toBe(['image/jpeg', 'image/png', 'image/webp'])
        ->and($cover->getAcceptedFileTypes())->not->toContain('image/svg+xml')
        ->and($cover->getAcceptedFileTypes())->not->toContain('image/*')
        ->and($cover->getMaxSize())->toBe(SafeImageUpload::MAX_SIZE_KB);
});

test('SafeImageUpload::apply keeps the upload type and replaces image/* with the safe list', function (): void {
    $upload = SafeImageUpload::apply(FileUpload::make('logo')->image(), 1024);

    expect($upload->getAcceptedFileTypes())->toBe(SafeImageUpload::MIME_TYPES)
        ->and($upload->getMaxSize())->toBe(1024);
});
