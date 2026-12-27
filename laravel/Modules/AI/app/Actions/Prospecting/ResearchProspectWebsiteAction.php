<?php

declare(strict_types=1);

namespace Modules\AI\Actions\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Modules\AI\Data\Prospect\WebsiteSignalData;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Spatie\QueueableAction\QueueableAction;

use function Safe\parse_url;

/**
 * FetchPublicPageAction -> AuditWebsiteFromHtmlAction -> prospect: reads ONE public page of the prospect's
 * declared website (fetch off by default), records signals and score, moves the stage to "researched" without ever
 * moving it back. A redirect to another domain is refused: the page must be the prospect's own.
 */
final class ResearchProspectWebsiteAction
{
    use QueueableAction;

    public function __construct(
        private readonly FindActiveProspectAction $find,
        private readonly FetchPublicPageAction $fetch,
        private readonly AuditWebsiteFromHtmlAction $audit,
        private readonly MoveProspectStageAction $move,
    ) {}

    public function execute(string $workspaceId, int $id): AiProspect
    {
        $prospect = $this->find->execute($workspaceId, $id);
        if ($prospect->website === null || $prospect->domain === null) {
            throw ValidationException::withMessages(['id' => 'Il prospect non ha un sito da analizzare.']);
        }

        $page = $this->fetch->execute($prospect->website);
        $finalHost = parse_url($page->finalUrl, PHP_URL_HOST);
        $host = is_string($finalHost) ? mb_strtolower($finalHost) : '';
        $domain = mb_strtolower($prospect->domain);
        if ($host !== $domain && ! str_ends_with($host, '.'.$domain)) {
            throw ValidationException::withMessages(['website' => 'Il sito rimanda a un altro dominio: analisi rifiutata.']);
        }

        $result = $this->audit->execute($page->html, $page->finalUrl, $page->seconds, $prospect->category ?? 'business');
        $prospect->signals = array_map(static fn (WebsiteSignalData $signal): array => $signal->toArray(), $result->signals);
        $prospect->score = min(100, $result->totalScore());
        $prospect->researched_at = Carbon::now();
        $prospect->save();

        return $this->move->execute($prospect, ProspectStageEnum::RESEARCHED, automatic: true);
    }
}
