<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\FailedJobResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\Job\Actions\Queue\RetryFailedJobsAction;
use Modules\Job\Filament\Support\JobPayload;
use Modules\Job\Models\FailedJob;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

use function Safe\json_encode;

class FailedJobsTable extends XotBaseResourceTable
{
    /**
     * Job falliti: job (dal payload), coda, prima riga dell'eccezione (intera nel tooltip), quando. Uuid, connessione e
     * payload dal selettore delle colonne; "Riprova" per riga.
     *
     * @return array<string, Column>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)->sortable(),
            'job' => TextColumn::make('job')
                ->state(static fn (FailedJob $record): ?string => JobPayload::shortName($record->payload))
                ->tooltip(static fn (FailedJob $record): ?string => JobPayload::displayName($record->payload))
                ->weight('medium')
                ->placeholder('—'),
            'queue' => TextColumn::make('queue')->badge()->color('gray')->searchable()->sortable(),
            'exception' => TextColumn::make('exception')
                ->formatStateUsing(static fn (?string $state): ?string => JobPayload::exceptionHeadline($state))
                ->color('danger')
                ->wrap()
                ->limit(120)
                ->searchable(),
            'failed_at' => TextColumn::make('failed_at')->dateTime()->sortable(),
            'uuid' => TextColumn::make('uuid')->copyable()->searchable()->toggleable(isToggledHiddenByDefault: true),
            'connection' => TextColumn::make('connection')->toggleable(isToggledHiddenByDefault: true),
            'payload' => TextColumn::make('payload')
                ->state(static fn (FailedJob $record): string => json_encode($record->payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->limit(80)
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * "Riprova" sulla riga (rimette il job in coda); eliminazione nel menu "⋮".
     *
     * @return array<int|string, Action|ActionGroup>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableActions(): array
    {
        return static::groupSecondaryRecordActions([
            'retry' => Action::make('retry')
                ->icon('heroicon-o-arrow-path')
                ->iconButton()
                ->requiresConfirmation()
                ->action(static function (FailedJob $record): void {
                    app(RetryFailedJobsAction::class)->execute($record->uuid);
                    Notification::make()->title((string) __('job::failed_jobs.messages.retried'))->success()->send();
                }),
            'delete' => DeleteAction::make(),
        ], ['retry']);
    }

    /**
     * "Riprova tutti" ed "Elimina tutti", con i messaggi tradotti.
     *
     * @return array<string, Action>
     *
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    public function getTableHeaderActions(): array
    {
        return [
            'retry_all' => Action::make('retry_all')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->action(static function (): void {
                    app(RetryFailedJobsAction::class)->execute();
                    Notification::make()
                        ->title((string) __('job::failed_jobs.messages.retried_all'))
                        ->success()
                        ->send();
                }),
            'delete_all' => Action::make('delete_all')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->color('danger')
                ->action(static function (): void {
                    FailedJob::truncate();
                    Notification::make()
                        ->title((string) __('job::failed_jobs.messages.deleted_all'))
                        ->success()
                        ->send();
                }),
        ];
    }
}
