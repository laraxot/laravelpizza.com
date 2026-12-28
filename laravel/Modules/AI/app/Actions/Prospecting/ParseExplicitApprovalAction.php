<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_split;

/**
 * Reads a human answer to "send this one message?" and accepts only an unambiguous yes for that single message
 * (Closer rule: one yes per message, never "yes to all"). "ok", "va bene", "yes but tomorrow" are not approvals.
 */
final class ParseExplicitApprovalAction
{
    use QueueableAction;

    private const array YES = ['yes', 'y', 'si', 'sì'];

    /** Words that turn one approval into a batch approval. */
    private const array BATCH = [
        'all', 'every', 'everyone', 'everything', 'rest', 'remaining', 'them', 'both', 'bulk', 'batch', 'each',
        'others', 'these', 'those', 'tutti', 'tutte', 'tutto', 'entrambi', 'entrambe', 'ognuno', 'ciascuno',
        'resto', 'rimanenti', 'altri', 'altre', 'questi', 'quelli',
    ];

    /** Words that make the yes conditional or doubtful. */
    private const array DOUBT = [
        'no', 'not', 'dont', "don't", 'wait', 'cancel', 'stop', 'but', 'maybe', 'later', 'hold', 'unless', 'if',
        'tomorrow', 'after', 'before', 'change', 'edit', 'non', 'aspetta', 'annulla', 'ma', 'però', 'pero',
        'forse', 'dopo', 'domani', 'se', 'prima', 'cambia', 'modifica', 'tardi',
    ];

    public function execute(string $reply): bool
    {
        $text = mb_strtolower(trim($reply));
        if ($text === '' || str_ends_with($text, '?')) {
            return false;
        }

        $words = preg_split('/[^\p{L}\']+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if ($words === [] || ! in_array($words[0], self::YES, true)) {
            return false;
        }

        foreach ($words as $index => $word) {
            if (in_array($word, self::BATCH, true) || ($index > 0 && in_array($word, self::DOUBT, true))) {
                return false;
            }
        }

        return true;
    }
}
