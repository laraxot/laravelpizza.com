<?php

declare(strict_types=1);

namespace Modules\Meetup\Tests\Feature\Admin;

use Filament\Facades\Filament;
use Modules\Meetup\Tests\TestCase;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Panels\XotPanel;

uses(TestCase::class);

/*
 * Back office di LaravelPizza (story 7-11): pannelli e componenti tolti per il tenant (config/local/laravelpizza/xra.php),
 * hub di /admin per il super-admin, organizzatore dritto nel suo pannello.
 * Regola generica: Modules/Xot/docs/panels-per-tenant.md; scelte del sito: Modules/Meetup/docs/back-office-panels.md
 */
function backOfficeUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole(Role::query()->firstOrCreate(['name' => $role, 'guard_name' => 'web']));

    return $user;
}

test('the panels LaravelPizza does not use are not registered', function (string $panel): void {
    expect(XotData::make()->disabled_panels)->toContain($panel)
        ->and(Filament::getPanel($panel, isStrict: true))->toBeNull();
})->with(['ai::admin', 'rating::admin', 'seo::admin', 'tenant::admin', 'ui::admin']);

test('the panels LaravelPizza uses are still registered as XotPanel', function (string $panel): void {
    expect(Filament::getPanel($panel, isStrict: true))->toBeInstanceOf(XotPanel::class);
})->with(['meetup::admin', 'user::admin', 'cms::admin', 'notify::admin', 'geo::admin']);

test('test pages and other projects integrations are hidden from the panels', function (string $panel, string $component): void {
    $classes = array_map(class_basename(...), [
        ...Filament::getPanel($panel)->getPages(),
        ...Filament::getPanel($panel)->getResources(),
    ]);

    expect($classes)->not->toContain($component);
})->with([
    ['geo::admin', 'DotswanMap'],
    ['geo::admin', 'LatLng'],
    ['notify::admin', 'SendAwsEmailPage'],
    ['notify::admin', 'Test'],
    ['user::admin', 'OauthClientResource'],
    ['user::admin', 'TeamResource'],
    ['user::admin', 'Passport'],
]);

test('hidden pages have no route', function (): void {
    $this->actingAs(backOfficeUser('super-admin'))
        ->get('/notify/admin/test')
        ->assertNotFound();
});

/*
 * Hub e redirect si verificano dalla risposta HTTP, non dall'action di Xot che elenca i pannelli: cosi' il test
 * descrive il comportamento che vede l'utente e non dipende da come Xot costruisce l'elenco.
 */
test('the super-admin gets the panels hub on /admin, with the organizer area first', function (): void {
    $this->actingAs(backOfficeUser('super-admin'))
        ->get('/admin')
        ->assertOk()
        ->assertSee((string) __('meetup::module.name'))
        ->assertSeeInOrder(['/meetup/admin', '/user/admin'], escape: false)
        ->assertDontSee('/rating/admin', escape: false);
});

test('the organizer with a single panel is sent straight to it', function (): void {
    $this->actingAs(backOfficeUser('meetup::admin'))
        ->get('/admin')
        ->assertRedirect(Filament::getPanel('meetup::admin')->getUrl());
});

test('the organizer area has a non technical sidebar title', function (): void {
    $this->actingAs(backOfficeUser('meetup::admin'))
        ->get('/meetup/admin')
        ->assertOk()
        ->assertSee((string) __('meetup::module.name'))
        ->assertDontSee('Meetup · ');
});
