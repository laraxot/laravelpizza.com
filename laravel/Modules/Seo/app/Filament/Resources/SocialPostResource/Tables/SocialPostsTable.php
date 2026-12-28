<?php

declare(strict_types=1);

namespace Modules\Seo\Filament\Resources\SocialPostResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Modules\Seo\Actions\Social\PublishSocialPostAction;
use Modules\Seo\Models\SocialPost;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Coda dei post: canale, testo, stato. Telegram: "Pubblica" lo invia dal sito. Altri canali: "Apri nel social"
 * apre la pagina di condivisione con il testo pronto, poi "Segna pubblicato".
 */
class SocialPostsTable extends XotBaseResourceTable
{
    /** @return array<int|string, Action|ActionGroup> */
    public function getTableActions(): array
    {
        return [
            'publish' => Action::make('publish')
                ->icon('heroicon-o-paper-airplane')
                ->color('success')
                ->requiresConfirmation()
                ->modalDescription(static fn (SocialPost $record): string => $record->message())
                ->visible(static fn (SocialPost $record): bool => $record->channel === SocialPost::CHANNEL_TELEGRAM && $record->status !== SocialPost::STATUS_PUBLISHED)
                ->action(static function (SocialPost $record): void {
                    $post = app(PublishSocialPostAction::class)->execute($record);
                    $post->status === SocialPost::STATUS_PUBLISHED
                        ? Notification::make()->success()->title(\trans_string('seo::social_post.published'))->send()
                        : Notification::make()->danger()->title((string) $post->error)->send();
                }),
            'share' => Action::make('share')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->visible(static fn (SocialPost $record): bool => $record->channel !== SocialPost::CHANNEL_TELEGRAM && $record->status !== SocialPost::STATUS_PUBLISHED)
                ->url(static fn (SocialPost $record): ?string => app(PublishSocialPostAction::class)->shareUrl($record), shouldOpenInNewTab: true),
            'more' => ActionGroup::make([
                'edit' => EditAction::make()
                    ->visible(static fn (SocialPost $record): bool => $record->status !== SocialPost::STATUS_PUBLISHED),
                'mark_published' => Action::make('mark_published')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(static fn (SocialPost $record): bool => $record->channel !== SocialPost::CHANNEL_TELEGRAM && $record->status !== SocialPost::STATUS_PUBLISHED)
                    ->action(static function (SocialPost $record): void {
                        app(PublishSocialPostAction::class)->markPublished($record);
                        Notification::make()->success()->title(\trans_string('seo::social_post.published'))->send();
                    }),
                'delete' => DeleteAction::make(),
            ]),
        ];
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
                ->options([
                    SocialPost::STATUS_DRAFT => \trans_string('seo::social_post.status.draft'),
                    SocialPost::STATUS_PUBLISHED => \trans_string('seo::social_post.status.published'),
                    SocialPost::STATUS_FAILED => \trans_string('seo::social_post.status.failed'),
                ]),
        ];
    }

    /** @return array<string, Column> */
    public function getTableColumns(): array
    {
        return [
            'channel' => TextColumn::make('channel')->badge(),
            'text' => TextColumn::make('text')->limit(120)->wrap(),
            'status' => TextColumn::make('status')
                ->badge()
                ->formatStateUsing(static fn (mixed $state): string => \trans_string('seo::social_post.status.'.(is_string($state) ? $state : 'draft')))
                ->color(static fn (mixed $state): string => match ($state) {
                    SocialPost::STATUS_PUBLISHED => 'success',
                    SocialPost::STATUS_FAILED => 'danger',
                    default => 'gray',
                }),
            'created_at' => TextColumn::make('created_at')->dateTime('d/m/Y H:i')->sortable(),
        ];
    }
}
