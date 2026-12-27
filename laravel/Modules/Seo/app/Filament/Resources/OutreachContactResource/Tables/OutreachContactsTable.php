<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\OutreachContactResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Carbon;
use Modules\AI\Exceptions\AiRequestException;
use Modules\Seo\Actions\Outreach\DraftOutreachEmailAction;
use Modules\Seo\Contracts\LinkableContentContract;
use Modules\Seo\Models\OutreachContact;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Contatti: "Prepara email" (l'AI scrive la bozza sul contenuto scelto), "Apri email" (client di posta di chi
 * invia, con oggetto e testo), "Segna inviata", "Link ottenuto".
 */
class OutreachContactsTable extends XotBaseResourceTable
{
    /** @return array<int|string, Action|ActionGroup> */
    public function getTableActions(): array
    {
        return [
            'draft' => Action::make('draft')
                ->icon('heroicon-o-sparkles')
                ->schema([
                    Select::make('pitch')
                        ->options(static fn (): array => self::linkableOptions())
                        ->required(),
                    TextInput::make('sender')
                        ->default(static function (): string {
                            $name = auth()->user()?->getAttribute('name');

                            $app = config('app.name');

                            return is_string($name) && $name !== '' ? $name : (is_string($app) ? $app : '');
                        })
                        ->required(),
                ])
                ->action(static function (OutreachContact $record, array $data): void {
                    $key = $data['pitch'] ?? null;
                    $pitch = is_string($key) ? (self::linkable()[$key] ?? null) : null;
                    if ($pitch === null) {
                        return;
                    }
                    $record->forceFill(['pitch_url' => $pitch['url']])->save();
                    try {
                        app(DraftOutreachEmailAction::class)->execute($record, $pitch['title'], $pitch['summary'], is_string($data['sender'] ?? null) ? $data['sender'] : '');
                    } catch (AiRequestException $e) {
                        Notification::make()->danger()->title($e->getMessage())->send();

                        return;
                    }
                    Notification::make()->success()->title(\trans_string('seo::outreach.drafted'))->send();
                }),
            'mail' => Action::make('mail')
                ->icon('heroicon-o-envelope')
                ->color('gray')
                ->visible(static fn (OutreachContact $record): bool => $record->mailtoUrl() !== null && is_string($record->draft_body) && $record->draft_body !== '')
                ->url(static fn (OutreachContact $record): ?string => $record->mailtoUrl()),
            'more' => ActionGroup::make([
                'sent' => Action::make('sent')
                    ->icon('heroicon-o-check')
                    ->requiresConfirmation()
                    ->visible(static fn (OutreachContact $record): bool => in_array($record->status, ['new', 'drafted'], true))
                    ->action(static fn (OutreachContact $record) => $record->forceFill(['status' => 'sent', 'contacted_at' => Carbon::now()])->save()),
                'linked' => Action::make('linked')
                    ->icon('heroicon-o-link')
                    ->color('success')
                    ->schema([TextInput::make('earned_link')->url()->required()])
                    ->visible(static fn (OutreachContact $record): bool => in_array($record->status, ['sent', 'replied'], true))
                    ->action(static fn (OutreachContact $record, array $data) => $record->forceFill(['status' => 'linked', 'earned_link' => $data['earned_link'] ?? null])->save()),
                'edit' => EditAction::make(),
            ]),
        ];
    }

    /**
     * Contenuti proposti dai moduli (LinkableContentContract), per URL.
     *
     * @return array<string, array{title: string, summary: string, url: string}>
     */
    public static function linkable(): array
    {
        $items = [];
        foreach (app()->tagged(LinkableContentContract::TAG) as $source) {
            if ($source instanceof LinkableContentContract) {
                foreach ($source->execute(app()->getLocale()) as $item) {
                    $items[$item['url']] = $item;
                }
            }
        }

        return $items;
    }

    /** @return array<string, string> */
    private static function linkableOptions(): array
    {
        return array_map(static fn (array $item): string => $item['title'], self::linkable());
    }

    /** @return array<int|string, BulkAction> */
    public function getTableBulkActions(): array
    {
        return [];
    }

    /** @return array<string, SelectFilter> */
    public function getTableFilters(): array
    {
        return [
            'status' => SelectFilter::make('status')
                ->options(array_combine(OutreachContact::STATUSES, array_map(static fn (string $s): string => \trans_string('seo::outreach.status.'.$s), OutreachContact::STATUSES))),
        ];
    }

    /** @return array<string, Column> */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->description(static fn (OutreachContact $record): ?string => $record->website),
            'topic' => TextColumn::make('topic'),
            'status' => TextColumn::make('status')
                ->badge()
                ->formatStateUsing(static fn (mixed $state): string => \trans_string('seo::outreach.status.'.(is_string($state) ? $state : 'new')))
                ->color(static fn (mixed $state): string => match ($state) {
                    'linked' => 'success',
                    'replied', 'sent' => 'info',
                    'declined' => 'danger',
                    default => 'gray',
                }),
            'earned_link' => TextColumn::make('earned_link')->url(static fn (OutreachContact $record): ?string => $record->earned_link, shouldOpenInNewTab: true)->limit(40),
            'contacted_at' => TextColumn::make('contacted_at')->date('d/m/Y')->sortable(),
        ];
    }
}
