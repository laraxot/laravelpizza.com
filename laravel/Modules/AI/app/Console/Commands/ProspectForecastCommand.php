<?php

declare(strict_types=1);

namespace Modules\AI\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Modules\AI\Actions\Prospecting\ForecastProspectPipelineAction;
use Modules\AI\Models\AiProspect;
use Webmozart\Assert\Assert;

use function Safe\preg_match;

final class ProspectForecastCommand extends Command
{
    protected $signature = 'ai:prospects:forecast
        {workspace : Authorized workspace identifier}
        {--month= : Month as YYYY-MM (default: current month)}';

    protected $description = 'Commit, likely and best case for the month, with pipeline health';

    public function handle(ForecastProspectPipelineAction $forecast): int
    {
        // `argument()` restituisce `mixed`: si verifica invece di forzare con un cast, che su
        // un array o un null darebbe un valore senza senso al posto di un errore chiaro.
        Assert::string($workspace = $this->argument('workspace'));

        $month = $this->option('month');
        if (is_string($month) && preg_match('/^\d{4}-(?:0[1-9]|1[0-2])$/', $month) !== 1) {
            $this->error('Usa --month=AAAA-MM.');

            return self::FAILURE;
        }
        $at = is_string($month) ? Carbon::createFromFormat('Y-m-d', $month.'-01') : Carbon::today();
        if (! $at instanceof Carbon) {
            return self::FAILURE;
        }

        $prospects = AiProspect::query()
            ->where('workspace_id', $workspace)
            ->with('activities')
            ->get();
        $result = $forecast->execute($prospects, $at);

        $money = static fn (int $cents): string => number_format($cents / 100, 2, ',', '.');
        $this->info('Mese '.$at->format('m/Y').': sicuro '.$money($result->commit).', probabile '.$money($result->likely)
            .', massimo '.$money($result->best).', già firmato '.$money($result->won).'.');
        $this->line($result->scaled && $result->winRate !== null
            ? 'Probabilità corrette sul tasso di chiusura reale: '.round($result->winRate * 100).'% su '.$result->closed.' trattative chiuse.'
            : 'Probabilità standard per fase (servono almeno 10 trattative chiuse per correggerle).');
        if ($result->rows !== []) {
            $this->table(['ID', 'Azienda', 'Fase', 'Valore', 'Probabilità', 'Pesato'], array_map(
                static fn (array $row): array => [$row['id'], $row['name'], $row['stage'], $money($row['value']), ($row['chance'] * 100).'%', $money($row['weighted'])],
                $result->rows,
            ));
        }
        foreach ($result->health as $issue) {
            $this->warn($issue['name'].': '.$issue['issue']);
        }

        return self::SUCCESS;
    }
}
