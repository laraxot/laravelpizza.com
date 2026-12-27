<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;

uses(TestCase::class);

/*
 * Pagine interne dei pannelli tecnici (story 7-14, issue #620): per ogni risorsa dei pannelli attivi per il tenant
 * elenco, creazione, modifica e scheda rispondono 200 al super-admin e non mostrano chiavi di traduzione grezze
 * ("notify::contact.fields.x.label", "fields.value.label"); lo stesso per le pagine custom del pannello.
 * Un pannello tolto con xra.disabled_panels non è registrato e si salta; le pagine nascoste con
 * xra.hidden_panel_components non sono tra quelle del pannello. Perché qui e non in Xot: la lista dei pannelli è quella
 * di LaravelPizza e la suite Project è quella che blocca la CI (vedi docs/audit/ui-ux-back-office-pagine-interne.md).
 */
const TECHNICAL_PANELS = ['cms::admin', 'notify::admin', 'job::admin', 'activity::admin', 'gdpr::admin', 'lang::admin', 'media::admin', 'geo::admin'];

function technicalPanelsSuperAdmin(): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

    return $user;
}

/**
 * Testo visibile della risposta: senza script, stili e attributi (lo snapshot di Livewire contiene nomi di classi).
 */
function technicalPanelsVisibleText(string $html): string
{
    $html = (string) preg_replace('#<(script|style|template)\b[^>]*>.*?</\1>#si', ' ', $html);

    return html_entity_decode(strip_tags($html));
}

/**
 * @return list<string>
 */
function technicalPanelsRawKeys(string $html): array
{
    preg_match_all('/\b[a-z_]+::[a-z_\-]+\.[a-z_.\-]+|\b(?:fields|actions|columns|filters|sections|tabs)\.[a-z_]+\.(?:label|placeholder|helper_text|tooltip|heading|description)\b/', technicalPanelsVisibleText($html), $matches);

    // Nomi di viste dei blocchi (`pub_theme::components…`) e di rotte (`gdpr::admin.resources…`) sono dati, non etichette.
    $keys = array_filter($matches[0], static fn (string $key): bool => ! str_starts_with($key, 'pub_theme::') && ! str_contains($key, '::admin.'));

    return array_values(array_unique($keys));
}

/**
 * Un record per le pagine di modifica e scheda: il primo che c'è, altrimenti uno dalla factory del modello.
 */
function technicalPanelsRecord(string $resource): ?Model
{
    /** @var class-string<resource> $resource */
    try {
        $record = $resource::getEloquentQuery()->first();
        if ($record instanceof Model) {
            return $record;
        }
        $model = $resource::getModel();

        return method_exists($model, 'factory') ? $model::factory()->create() : null;
    } catch (\Throwable) {
        return null;
    }
}

/**
 * @return array<string, string> etichetta → URL
 */
function technicalPanelsUrls(Panel $panel): array
{
    $urls = [];
    foreach ($panel->getResources() as $resource) {
        /** @var class-string<resource> $resource */
        $pages = $resource::getPages();
        $record = null;
        foreach (array_keys($pages) as $name) {
            $needsRecord = ! in_array($name, ['index', 'create'], true);
            if ($needsRecord) {
                $record ??= technicalPanelsRecord($resource);
                if (! $record instanceof Model) {
                    continue;
                }
            }
            $urls[class_basename($resource).'::'.$name] = $resource::getUrl($name, $needsRecord ? ['record' => $record] : [], panel: $panel->getId());
        }
    }
    foreach ($panel->getPages() as $page) {
        /** @var class-string<Page> $page */
        $urls[class_basename($page)] = $page::getUrl(panel: $panel->getId());
    }

    return $urls;
}

test('every internal page of the technical panels renders for the super-admin without raw translation keys', function (string $panelId): void {
    $panel = Filament::getPanel($panelId, isStrict: true);
    if (! $panel instanceof Panel) {
        $this->markTestSkipped($panelId.' non è attivo per questo tenant.');
    }
    Filament::setCurrentPanel($panel);
    $this->actingAs(technicalPanelsSuperAdmin());

    $problems = [];
    foreach (technicalPanelsUrls($panel) as $label => $url) {
        $response = $this->get($url);
        // Un cluster rimanda alla sua prima pagina: si segue il rinvio se resta nello stesso pannello.
        $location = (string) $response->headers->get('Location');
        if ($response->isRedirect() && str_contains($location, '/'.$panel->getPath().'/')) {
            $response = $this->get($location);
        }
        if ($response->getStatusCode() !== 200) {
            $exception = $response->exception instanceof \Throwable ? ' '.class_basename($response->exception).': '.mb_substr($response->exception->getMessage(), 0, 160) : '';
            $problems[] = $label.' '.$url.' → '.$response->getStatusCode().$exception;

            continue;
        }
        // Il visore dei log mostra il contenuto dei file di log, che può contenere qualsiasi chiave.
        $raw = $label === 'LogViewer' ? [] : technicalPanelsRawKeys((string) $response->getContent());
        if ($raw !== []) {
            $problems[] = $label.' '.$url.' → chiavi grezze: '.implode(', ', array_slice($raw, 0, 5));
        }
    }

    expect($problems)->toBe([], implode("\n", $problems));
})->with(TECHNICAL_PANELS);
