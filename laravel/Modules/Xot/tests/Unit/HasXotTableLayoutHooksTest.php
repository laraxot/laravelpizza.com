<?php

declare(strict_types=1);
use Filament\Tables\Columns\Column;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\RecordActionsPosition;
use Modules\Xot\Filament\Traits\HasXotTable;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

function invokeProtectedTableHook(object $instance, string $method): mixed
{
    $reflection = new ReflectionMethod($instance, $method);

    return $reflection->invoke($instance);
}

test('getTableFiltersLayout default e override', function (): void {
    $default = new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }
    };

    // Default delle pagine interne dei pannelli (#620, Modules/Xot/docs/back-office-internal-pages.md): filtri a tendina
    Assert::assertSame(FiltersLayout::Dropdown, invokeProtectedTableHook($default, 'getTableFiltersLayout'));

    $custom = new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }

        protected function getTableFiltersLayout(): FiltersLayout
        {
            return FiltersLayout::AboveContent;
        }
    };

    Assert::assertSame(FiltersLayout::AboveContent, invokeProtectedTableHook($custom, 'getTableFiltersLayout'));
});

test('getTableRecordActionsPosition default e override', function (): void {
    $default = new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }
    };

    // Default (#620): azioni di riga dopo le colonne, lo standard di Filament
    Assert::assertSame(RecordActionsPosition::AfterColumns, invokeProtectedTableHook($default, 'getTableRecordActionsPosition'));

    $custom = new class
    {
        use HasXotTable;

        public string $tableSearch = '';

        /** @return array<string, Column> */
        public function getTableColumns(): array
        {
            return [];
        }

        protected function getTableRecordActionsPosition(): RecordActionsPosition
        {
            return RecordActionsPosition::BeforeColumns;
        }
    };

    Assert::assertSame(RecordActionsPosition::BeforeColumns, invokeProtectedTableHook($custom, 'getTableRecordActionsPosition'));
});
