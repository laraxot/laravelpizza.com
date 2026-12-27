<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Modules\Lang\Actions\GetTransPathAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\User\Filament\Resources\RoleResource;
use Modules\Xot\Actions\Trans\ShouldWriteMissingTranslationsAction;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * Scritture a runtime dei file di lingua (Modules/Xot/docs/auto-label-write.md): mai in produzione, mai sotto test,
 * poi `xot.auto_label.write`, poi `lang.save_missing_translations`, altrimenti solo in `local`.
 */
beforeEach(function (): void {
    $this->originalEnvironment = $this->app['env'];
});

afterEach(function (): void {
    $this->app['env'] = $this->originalEnvironment;
});

it('never allows writes under the test runner', function (): void {
    Config::set('xot.auto_label.write', true);

    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeFalse();
});

it('never allows writes in production', function (): void {
    $this->app['env'] = 'production';
    Config::set('xot.auto_label.write', true);

    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeFalse();
});

it('follows xot.auto_label.write outside production and tests', function (): void {
    $this->app['env'] = 'local';

    Config::set('xot.auto_label.write', false);
    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeFalse();

    Config::set('xot.auto_label.write', true);
    $this->app['env'] = 'staging';
    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeTrue();
});

it('keeps the previous default (local only) when nothing is configured', function (): void {
    Config::set('xot.auto_label', []);
    Config::set('lang.save_missing_translations', null);

    $this->app['env'] = 'local';
    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeTrue();

    $this->app['env'] = 'staging';
    expect(app(ShouldWriteMissingTranslationsAction::class)->execute())->toBeFalse();
});

it('writes no language file when the switch is off', function (): void {
    $this->app['env'] = 'local';
    Config::set('xot.auto_label.write', false);
    $target = sys_get_temp_dir().'/auto-label-write-'.bin2hex(random_bytes(4)).'.php';
    $this->app->instance(GetTransPathAction::class, new class($target) extends GetTransPathAction
    {
        public function __construct(private readonly string $target) {}

        public function execute(string $key): string
        {
            return $this->target;
        }
    });

    app(SaveTransAction::class)->execute('xot::prova.fields.campo.label', 'campo');

    expect(File::exists($target))->toBeFalse();
});

it('returns a deterministic navigation sort without writing anything', function (): void {
    $first = RoleResource::getNavigationSort();
    $second = RoleResource::getNavigationSort();

    expect($first)->toBe($second)
        ->and($first === null || is_int($first))->toBeTrue();
});

it('has no rand() left in the navigation trait', function (): void {
    $source = File::get(base_path('Modules/Xot/app/Filament/Traits/NavigationLabelTrait.php'));

    expect($source)->not->toContain('rand(')
        ->and($source)->not->toContain('SaveTransAction');
});
