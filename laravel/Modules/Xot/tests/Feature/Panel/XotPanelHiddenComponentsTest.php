<?php

declare(strict_types=1);

use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Pages\MainDashboard;
use Modules\Xot\Filament\Panels\XotPanel;
use Modules\Xot\Filament\Widgets\PanelsHubWidget;
use Modules\Xot\Providers\Filament\XotBasePanelProvider;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Pannelli per tenant (Modules/Xot/docs/panels-per-tenant.md): XotPanel toglie le classi che corrispondono ai pattern,
 * senza pattern non cambia niente.
 */
it('matches hidden components by short or full class name', function (): void {
    $panel = XotPanel::make()->hiddenComponents(['*Hub*', 'Modules\\Xot\\Filament\\Pages\\Main*']);

    expect($panel->isHiddenComponent(PanelsHubWidget::class))->toBeTrue()
        ->and($panel->isHiddenComponent(MainDashboard::class))->toBeTrue()
        ->and($panel->isHiddenComponent(XotBasePanelProvider::class))->toBeFalse();
});

it('hides nothing without patterns', function (): void {
    $panel = XotPanel::make();

    expect($panel->getHiddenComponentPatterns())->toBe([])
        ->and($panel->isHiddenComponent(MainDashboard::class))->toBeFalse();
});

it('removes hidden pages and widgets when the panel registers', function (): void {
    $panel = XotPanel::make()->id('xot-test::hidden')->path('xot-test-hidden')
        ->pages([MainDashboard::class])
        ->widgets([PanelsHubWidget::class])
        ->hiddenComponents(['MainDashboard', 'PanelsHub*']);

    $panel->register();

    expect($panel->getPages())->toBe([])
        ->and($panel->getWidgets())->toBe([]);
});

it('keeps unsaved changes alerts on and SPA off by default in the base provider', function (): void {
    $reflection = new ReflectionClass(XotBasePanelProvider::class);
    $defaults = $reflection->getDefaultProperties();

    expect($defaults['unsavedChangesAlerts'])->toBeTrue()
        ->and($defaults['spa'])->toBeNull()
        ->and($defaults['databaseNotifications'])->toBeFalse()
        ->and((new ReflectionClass(XotData::class))->getProperty('panels_spa')->getDefaultValue())->toBeFalse();
});
