<?php

declare(strict_types=1);

namespace Modules\AI\Console\Commands;

use Illuminate\Console\Command;
use Modules\AI\Actions\Prospecting\AssessProspectWinBackAction;
use Modules\AI\Actions\Prospecting\ComputeProspectFollowUpAction;
use Modules\AI\Enums\ProspectFollowUpStateEnum;
use Modules\AI\Enums\ProspectWinBackStateEnum;
use Modules\AI\Models\AiProspect;
use Webmozart\Assert\Assert;

/**
 * The day's list for a person: who answered, which follow-ups are due, which lost deals are ready for one win-back.
 * It prints only: drafting and sending stay human steps.
 */
final class ProspectAgendaCommand extends Command
{
    protected $signature = 'ai:prospects:agenda {workspace : Authorized workspace identifier}';

    protected $description = 'List replies to answer, follow-ups due and win-backs ready (prints only)';

    public function handle(ComputeProspectFollowUpAction $followUp, AssessProspectWinBackAction $winBack): int
    {
        // `argument()` restituisce `mixed`: si verifica invece di forzare con un cast, che su
        // un array o un null darebbe un valore senza senso al posto di un errore chiaro.
        Assert::string($workspace = $this->argument('workspace'));

        $rows = [];
        AiProspect::query()
            ->where('workspace_id', $workspace)
            ->where('is_suppressed', false)
            ->with('activities')
            ->orderBy('id')
            ->chunk(200, function ($prospects) use (&$rows, $followUp, $winBack): void {
                foreach ($prospects as $prospect) {
                    $state = $followUp->execute($prospect, $prospect->activities);
                    if (in_array($state->state, [ProspectFollowUpStateEnum::YOUR_TURN, ProspectFollowUpStateEnum::DUE], true)) {
                        $rows[] = [$prospect->id, $prospect->name ?? $prospect->domain, $state->state->getLabel(), $state->reason];

                        continue;
                    }
                    $back = $winBack->execute($prospect, $prospect->activities);
                    if ($back->state === ProspectWinBackStateEnum::READY) {
                        $rows[] = [$prospect->id, $prospect->name ?? $prospect->domain, $back->state->getLabel(), $back->reason];
                    }
                }
            });

        if ($rows === []) {
            $this->info('Niente da fare oggi.');

            return self::SUCCESS;
        }
        $this->table(['ID', 'Azienda', 'Stato', 'Perché'], $rows);

        return self::SUCCESS;
    }
}
