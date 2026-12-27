<?php

declare(strict_types=1);

namespace Modules\Seo\Actions\Outreach;

use Modules\AI\Actions\Chat\RequestStructuredChatAction;
use Modules\AI\Datas\StructuredChatRequestData;
use Modules\Seo\Models\OutreachContact;
use Spatie\QueueableAction\QueueableAction;

/**
 * Bozza dell'email per un contatto (blog, giornalista, newsletter) scritta dall'AI: breve, personale, con il
 * contenuto proposto (`pitch_url`) e cosa ci guadagna chi legge. L'email la manda una persona (mailto del contatto):
 * qui nulla parte da solo, niente invii in massa.
 */
final class DraftOutreachEmailAction
{
    use QueueableAction;

    public function execute(OutreachContact $contact, string $pitchTitle, string $pitchSummary, string $senderName, string $locale = 'it'): OutreachContact
    {
        $result = app(RequestStructuredChatAction::class)->execute(new StructuredChatRequestData(
            system: "Scrivi un'email di contatto breve (max 120 parole) e personale nella lingua '{$locale}'. Regole: rivolgiti alla persona per nome, "
                .'spiega in una frase perche\' il contenuto puo\' interessare i suoi lettori (usa l\'argomento e le note), proponi i dati come fonte '
                .'da citare liberamente, includi una volta il link del contenuto proposto (cosi\' com\'e\'), nessuna richiesta esplicita di link ne\' di scambio link, nessun compenso, niente toni promozionali, '
                .'nessun dato inventato; chiudi con la firma del mittente. Niente markdown.',
            user: "Destinatario: {$contact->name}\nSito: ".($contact->website ?? 'n.d.')."\nArgomento: ".($contact->topic ?? 'n.d.')
                ."\nNote: ".($contact->notes ?? '')."\nContenuto proposto: {$pitchTitle}\nSommario: {$pitchSummary}\nLink: ".($contact->pitch_url ?? '')
                ."\nMittente: {$senderName}",
            schemaName: 'seo_outreach_email',
            schema: [
                'type' => 'object',
                'additionalProperties' => false,
                'required' => ['subject', 'body'],
                'properties' => ['subject' => ['type' => 'string'], 'body' => ['type' => 'string']],
            ],
            webSearch: false,
            temperature: 0.5,
            maxTokens: 1200,
            webSearchRequired: false,
        ));

        $subject = $result->data['subject'] ?? '';
        $body = $result->data['body'] ?? '';
        $contact->forceFill([
            'draft_subject' => is_string($subject) ? mb_substr(trim($subject), 0, 250) : '',
            'draft_body' => is_string($body) ? trim($body) : '',
            'status' => $contact->status === 'new' ? 'drafted' : $contact->status,
        ])->save();

        return $contact;
    }
}
