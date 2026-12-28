<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Models\AiProspectConsent;
use Spatie\QueueableAction\QueueableAction;

/**
 * Records a documented legal basis for one channel and purpose. The evidence is mandatory (form, contract clause,
 * signed request): without it there is nothing to show the Garante.
 */
final class RecordProspectConsentAction
{
    use QueueableAction;

    private const array BASES = ['consent', 'contract', 'existing_customer', 'documented_exception'];

    public function __construct(private readonly FindActiveProspectAction $find) {}

    public function execute(
        string $workspace,
        int $id,
        ProspectChannelEnum $channel,
        string $basis,
        string $evidence,
        string $recordedBy,
        string $purpose = 'marketing',
        ?Carbon $grantedAt = null,
        ?Carbon $expiresAt = null,
    ): AiProspectConsent {
        $prospect = $this->find->execute($workspace, $id);
        $evidence = trim($evidence);

        if (! in_array($basis, self::BASES, true)) {
            throw ValidationException::withMessages(['basis' => 'Base giuridica non riconosciuta.']);
        }
        if ($evidence === '' || mb_strlen($evidence) > 5000 || trim($recordedBy) === '') {
            throw ValidationException::withMessages(['evidence' => 'Prova e operatore sono obbligatori.']);
        }
        $grantedAt ??= Carbon::now();
        if ($expiresAt !== null && $expiresAt->lessThanOrEqualTo($grantedAt)) {
            throw ValidationException::withMessages(['expires_at' => 'La scadenza deve seguire la data del consenso.']);
        }

        return AiProspectConsent::query()->create([
            'workspace_id' => $workspace,
            'public_id' => $prospect->public_id,
            'channel' => $channel,
            'purpose' => $purpose,
            'basis' => $basis,
            'evidence' => $evidence,
            'recorded_by' => trim($recordedBy),
            'granted_at' => $grantedAt,
            'expires_at' => $expiresAt,
        ]);
    }
}
