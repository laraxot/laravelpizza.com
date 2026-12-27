<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Modules\AI\Enums\ProspectReplyIntentEnum;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;
use function Safe\preg_replace;
use function Safe\preg_split;

/**
 * Deterministic first pass on a received reply, Italian and English. Opt-out and legal escalation are decided here,
 * before and regardless of any model: when a host adds an LLM it may only refine UNKNOWN. Quoted text (our own
 * message, its footer with "non scrivetemi piu'") is removed first, so a reply never matches our own words.
 * Words common in Italian signatures and disclaimers ("sede legale", "GDPR", "Garante") are deliberately not
 * triggers on their own.
 */
final class ClassifyProspectReplyAction
{
    use QueueableAction;

    /** @var array<string, list<string>> intent value => regex fragments, checked in this order */
    private const array RULES = [
        'unsubscribe' => [
            'unsubscribe', 'remove me', 'take me off', 'stop (?:emailing|messaging|contacting|writing)',
            'do ?n[o\']?t (?:contact|email|message|call|write)', 'please stop', 'leave me alone',
            'cancella(?:temi|mi|re)', 'rimuove(?:temi|rmi)', 'rimuovi(?:mi)?', 'disiscriv\w*',
            'non (?:mi |ci )?(?:scriv\w*|contatt\w*|chiam\w*)(?: piu)?', 'non voglio (?:piu |essere )?(?:contattat\w|ricevere)',
            'basta (?:email|mail|messaggi)', 'togliete(?:mi|ci)',
        ],
        'escalate' => [
            'lawyer', 'attorney', 'lawsuit', 'cease and desist', 'harass\w*', 'legal action', 'report you',
            'avvocat\w*', '(?:ufficio|vie|azioni?|azione) legal[ei]', 'diffid\w*', 'querel\w*', 'denunc\w*',
            '(?:segnal\w*|esposto|ricorso) (?:al|presso il) garante', 'reclamo', 'molestia', 'stalking',
            'trattamento illecito', 'violazione (?:della )?privacy',
        ],
        'not_interested' => [
            'not interested', 'no,? thanks?', 'no thank you', 'not a (?:good )?fit', 'we(?:\'re| are) all set',
            'went with (?:someone|another|a different)', 'no longer (?:interested|needed)', 'not for us', 'wrong person',
            'non (?:mi |ci )?interessa', 'non siamo interessati', 'non sono interessat\w', 'no,? grazie',
            'siamo (?:gia )?a posto', 'abbiamo gia (?:un|una|il|lo|chi)', 'non fa per noi', 'persona sbagliata',
            'non (?:ne )?abbiamo bisogno',
        ],
        'out_of_office' => [
            'out of (?:the )?office', 'auto(?:matic)?[- ]?reply', 'on (?:vacation|holiday|leave)',
            'fuori (?:sede|ufficio)', 'in ferie', 'risposta automatica', 'assente (?:fino|dal)', 'rientrero',
        ],
        'interested' => [
            'interested', 'sounds good', 'let\'?s talk', 'book a call', 'schedule a (?:call|meeting)', 'call me', 'tell me more',
            'mi interessa', 'ci interessa', 'interessante', 'sentiamoci', 'chiamatemi', 'chiamami', 'fissiamo',
            'volentieri', 'mandatemi (?:il preventivo|i prezzi|info)', 'quando (?:possiamo|potete)',
        ],
    ];

    public function execute(string $reply): ProspectReplyIntentEnum
    {
        $text = $this->normalize($this->withoutQuotedText($reply));
        if ($text === '') {
            return ProspectReplyIntentEnum::UNKNOWN;
        }

        if (preg_match('/^(?:stop|basta|unsubscribe|cancellami|rimuovimi)[.!]*$/u', $text) === 1) {
            return ProspectReplyIntentEnum::UNSUBSCRIBE;
        }

        foreach (self::RULES as $intent => $fragments) {
            if (preg_match('/\b(?:'.implode('|', $fragments).')\b/u', $text) === 1) {
                return ProspectReplyIntentEnum::from($intent);
            }
        }

        return str_contains($text, '?') ? ProspectReplyIntentEnum::QUESTION : ProspectReplyIntentEnum::UNKNOWN;
    }

    private function withoutQuotedText(string $reply): string
    {
        $kept = [];
        foreach (preg_split('/\R/u', $reply) as $line) {
            $trimmed = is_string($line) ? trim($line) : '';
            if (preg_match('/^(?:on .+ wrote:|il giorno .+ ha scritto:|-----\s*(?:original|messaggio originale)|da:\s|from:\s)/iu', $trimmed) === 1) {
                break;
            }
            if (! str_starts_with($trimmed, '>')) {
                $kept[] = $trimmed;
            }
        }

        return implode(' ', $kept);
    }

    /** Lower case, accents folded ("più" -> "piu", "già" -> "gia"), single spaces. */
    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        $text = strtr($text, ['à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'í' => 'i', 'ò' => 'o', 'ó' => 'o', 'ù' => 'u', 'ú' => 'u', '’' => "'"]);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
