<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Job\Actions\Queue\RetryFailedJobsAction;
use Modules\Job\Filament\Resources\FailedJobResource;
use Modules\Job\Filament\Support\JobPayload;
use Modules\Job\Models\FailedJob;
use Modules\Xot\Filament\Widgets\XotBaseTableWidget;
use Override;

/**
 * Ultimi job falliti nel Job Monitor: job, coda, prima riga dell'errore, quando; "Riprova" per riga e "Riprova tutti".
 * L'elenco completo resta nella risorsa dei job falliti ("Vedi tutti").
 *
 * @see Modules/Job/docs/admin-panel-pages.md
 */
class FailedJobsWidget extends XotBaseTableWidget
{
    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    /**
     * @see Modules/Job/docs/admin-panel-pages.md
     */
    #[Override]
    public function table(Table $table): Table
    {
        return $table
            ->query(FailedJob::query()->latest('failed_at')->limit(5))
            ->heading((string) __('job::job_monitor.failed.heading'))
            ->columns([
                TextColumn::make('job')
                    ->label((string) __('job::job_monitor.columns.job'))
                    ->state(static fn (FailedJob $record): ?string => JobPayload::shortName($record->payload))
                    ->tooltip(static fn (FailedJob $record): ?string => JobPayload::displayName($record->payload))
                    ->weight('medium')
                    ->placeholder('—'),
                TextColumn::make('queue')->label((string) __('job::job_monitor.columns.queue'))->badge()->color('gray'),
                TextColumn::make('exception')
                    ->label((string) __('job::job_monitor.columns.error'))
                    ->formatStateUsing(static fn (?string $state): ?string => JobPayload::exceptionHeadline($state))
                    ->tooltip(static fn (FailedJob $record): ?string => JobPayload::exceptionHeadline($record->exception))
                    ->color('danger')
                    ->limit(70),
                TextColumn::make('failed_at')
                    ->label((string) __('job::job_monitor.columns.failed_at'))
                    ->since()
                    ->dateTimeTooltip(),
            ])
            ->recordActions([
                Action::make('retry')
                    ->label((string) __('job::job_monitor.actions.retry'))
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->action(static function (FailedJob $record): void {
                        app(RetryFailedJobsAction::class)->execute($record->uuid);
                        Notification::make()->title((string) __('job::failed_jobs.messages.retried'))->success()->send();
                    }),
            ])
            ->headerActions([
                Action::make('retry_all')
                    ->label((string) __('job::job_monitor.actions.retry_all'))
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->visible(static fn (): bool => FailedJob::query()->exists())
                    ->action(static function (): void {
                        app(RetryFailedJobsAction::class)->execute();
                        Notification::make()->title((string) __('job::failed_jobs.messages.retried_all'))->success()->send();
                    }),
                Action::make('all')
                    ->label((string) __('job::job_monitor.actions.view_all'))
                    ->color('gray')
                    ->url(static fn (): string => FailedJobResource::getUrl('index')),
            ])
            ->stackedOnMobile()
            ->paginated(false)
            ->emptyStateIcon('heroicon-o-check-circle')
            ->emptyStateHeading((string) __('job::job_monitor.failed.empty'));
    }

    /**
     * Riquadro di sola consultazione: niente selezione multipla ne' azioni di massa.
     *
     * @return array<string, never>
     */
    #[Override]
    public function getTableBulkActions(): array
    {
        return [];
    }
}
