<?php

declare(strict_types=1);

namespace Modules\AI\Filament\Resources\AiActionProposalResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\AI\Adapters\AiActionHandlerRegistry;
use Modules\AI\Models\AiActionProposal;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

/**
 * Cosa serve per decidere: anteprima, spiegazione e fonti consultate dall'AI.
 * Convenzione agnostica del payload: `explanation` (testo) e `sources` (lista di {url, title},
 * come le citazioni di RequestStructuredChatAction); se mancano, i campi non compaiono.
 */
class AiActionProposalInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'type' => TextEntry::make('type')
                ->badge()
                ->color('gray')
                ->formatStateUsing(static fn (mixed $state): string => app(AiActionHandlerRegistry::class)->label(SafeStringCastAction::cast($state))),
            'status' => TextEntry::make('status')->badge(),
            'preview' => TextEntry::make('preview')->columnSpanFull(),
            'explanation' => TextEntry::make('explanation')
                ->label(\trans_string('ai::action_proposal.details.explanation'))
                ->state(static fn (AiActionProposal $record): ?string => self::explanation($record))
                ->visible(static fn (AiActionProposal $record): bool => self::explanation($record) !== null)
                ->columnSpanFull(),
            'sources' => TextEntry::make('sources')
                ->label(\trans_string('ai::action_proposal.details.sources'))
                ->state(static fn (AiActionProposal $record): ?HtmlString => self::sources($record))
                ->visible(static fn (AiActionProposal $record): bool => self::sources($record) !== null)
                ->columnSpanFull(),
            'error' => TextEntry::make('error')
                ->color('danger')
                ->visible(static fn (AiActionProposal $record): bool => filled($record->error))
                ->columnSpanFull(),
            'created_at' => TextEntry::make('created_at')->dateTime('d/m/Y H:i'),
            'confirmed_at' => TextEntry::make('confirmed_at')->dateTime('d/m/Y H:i')->placeholder('—'),
            'executed_at' => TextEntry::make('executed_at')->dateTime('d/m/Y H:i')->placeholder('—'),
        ];
    }

    private static function explanation(AiActionProposal $record): ?string
    {
        $text = $record->payload['explanation'] ?? null;

        return is_string($text) && trim($text) !== '' && ! str_contains((string) $record->preview, trim($text)) ? trim($text) : null;
    }

    /** Fonti come link cliccabili (aperti in una nuova scheda), testo sempre escapato. */
    private static function sources(AiActionProposal $record): ?HtmlString
    {
        $sources = $record->payload['sources'] ?? null;
        if (! is_array($sources)) {
            return null;
        }
        $items = [];
        foreach ($sources as $source) {
            $url = is_array($source) ? ($source['url'] ?? null) : null;
            if (! is_string($url) || ! Str::startsWith(Str::lower($url), ['https://', 'http://'])) {
                continue;
            }
            $title = is_array($source) && is_string($source['title'] ?? null) && $source['title'] !== '' ? $source['title'] : $url;
            $items[] = '<li><a style="text-decoration: underline; text-underline-offset: 2px;" href="'.e($url).'" target="_blank" rel="noopener noreferrer">'.e($title).'</a></li>';
        }

        return $items === [] ? null : new HtmlString('<ul style="list-style: disc; padding-inline-start: 1.25rem;">'.implode('', $items).'</ul>');
    }
}
