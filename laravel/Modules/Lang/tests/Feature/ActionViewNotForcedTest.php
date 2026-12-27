<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Modules\Lang\Tests\TestCase;

uses(TestCase::class);

/*
 * LangServiceProvider traduce le azioni ma non ne sceglie lo stile (Modules/Lang/docs/filament-auto-labels.md): prima ogni
 * azione senza record diventava `button()` e scavalcava la vista che Filament sceglie per il contesto.
 */
it('does not force the button view on actions', function (): void {
    $action = Action::make('logout');

    // Senza vista esplicita, il contesto (menu utente, filtri, righe) puo' ancora applicare la sua vista di default.
    $action->defaultView(Action::LINK_VIEW);

    expect($action->getView())->toBe(Action::LINK_VIEW)
        ->and($action->isButton())->toBeFalse();
});
