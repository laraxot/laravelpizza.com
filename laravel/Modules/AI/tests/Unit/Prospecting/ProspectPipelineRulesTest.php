<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Prospecting;

use Illuminate\Support\Carbon;
use Modules\AI\Actions\Prospecting\AssessProspectWinBackAction;
use Modules\AI\Actions\Prospecting\ClassifyProspectReplyAction;
use Modules\AI\Actions\Prospecting\ComputeProspectFollowUpAction;
use Modules\AI\Actions\Prospecting\ForecastProspectPipelineAction;
use Modules\AI\Actions\Prospecting\ParseExplicitApprovalAction;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Enums\ProspectFollowUpStateEnum;
use Modules\AI\Enums\ProspectReplyIntentEnum;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Enums\ProspectWinBackStateEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Modules\AI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Regole commerciali pure (Closer), senza database: i modelli non vengono salvati.
 */

/** @param array<string, mixed> $attributes */
function prospect(array $attributes = []): AiProspect
{
    $prospect = new AiProspect([
        'workspace_id' => 'demo',
        'public_id' => str_repeat('a', 64),
        'name' => 'Studio Demo',
        'source_provider' => 'manual',
        'source_url' => 'https://example.org/',
        ...$attributes,
    ]);
    $prospect->id = 1;

    return $prospect;
}

function activity(string $date, ProspectActivityTypeEnum $type, ?string $direction = AiProspectActivity::OUT, ?ProspectReplyIntentEnum $intent = null): AiProspectActivity
{
    return new AiProspectActivity([
        'workspace_id' => 'demo',
        'ai_prospect_id' => 1,
        'occurred_at' => Carbon::parse($date),
        'channel' => ProspectChannelEnum::EMAIL,
        'type' => $type,
        'direction' => $direction,
        'intent' => $intent,
    ]);
}

test('accepts only an unambiguous yes for a single message', function (string $reply, bool $expected): void {
    Assert::assertSame($expected, app(ParseExplicitApprovalAction::class)->execute($reply));
})->with([
    'yes' => ['yes', true],
    'Yes.' => ['Yes.', true],
    'y' => ['y', true],
    'yes, send it' => ['yes, send it', true],
    'sì' => ['sì', true],
    'si, invialo' => ['si, invialo', true],
    'ok' => ['ok', false],
    'va bene' => ['va bene', false],
    'sure' => ['sure', false],
    'yes to all' => ['yes to all', false],
    'sì a tutti' => ['sì a tutti', false],
    'yes but tomorrow' => ['yes but tomorrow', false],
    'sì ma domani' => ['sì ma domani', false],
    'question' => ['yes?', false],
    'empty' => ['', false],
])->group('AI-PROSPECTING-APPROVAL');

test('classifies replies with deterministic rules before any model', function (string $reply, ProspectReplyIntentEnum $intent): void {
    Assert::assertSame($intent, app(ClassifyProspectReplyAction::class)->execute($reply));
})->with([
    'it unsubscribe' => ['Cancellatemi dalla vostra lista, grazie', ProspectReplyIntentEnum::UNSUBSCRIBE],
    'it do not write' => ['Non scriveteci più per favore', ProspectReplyIntentEnum::UNSUBSCRIBE],
    'single stop' => ['STOP', ProspectReplyIntentEnum::UNSUBSCRIBE],
    'en unsubscribe' => ['Please remove me from your list', ProspectReplyIntentEnum::UNSUBSCRIBE],
    'it lawyer' => ['Il nostro avvocato vi invierà una diffida', ProspectReplyIntentEnum::ESCALATE],
    'it garante' => ['Farò una segnalazione al Garante', ProspectReplyIntentEnum::ESCALATE],
    'it no thanks' => ['No grazie, siamo già a posto', ProspectReplyIntentEnum::NOT_INTERESTED],
    'it not interested' => ['Non ci interessa', ProspectReplyIntentEnum::NOT_INTERESTED],
    'en all set' => ["Thanks, we're all set", ProspectReplyIntentEnum::NOT_INTERESTED],
    'it ooo' => ['Sono in ferie fino al 3 settembre, risposta automatica', ProspectReplyIntentEnum::OUT_OF_OFFICE],
    'it interested' => ['Mi interessa, chiamatemi giovedì', ProspectReplyIntentEnum::INTERESTED],
    'question' => ['Quanto costa il servizio?', ProspectReplyIntentEnum::QUESTION],
    'unknown' => ['Ricevuto.', ProspectReplyIntentEnum::UNKNOWN],
    'signature is not escalation' => ["Ricevuto, ne parlo con il titolare.\nSede legale: Via Roma 1 - Informativa GDPR e Garante privacy", ProspectReplyIntentEnum::UNKNOWN],
    'quoted footer ignored' => ["Mi interessa\n> Se preferisce non ricevere altri messaggi risponda no grazie", ProspectReplyIntentEnum::INTERESTED],
    'outlook quote ignored' => ["Volentieri\nDa: Studio Demo\nnon scriveteci più", ProspectReplyIntentEnum::INTERESTED],
])->group('AI-PROSPECTING-REPLY');

test('follow-ups come 2, 2 and 4 days apart and a weekend moves to Monday', function (): void {
    $action = app(ComputeProspectFollowUpAction::class);
    $prospect = prospect(['stage' => ProspectStageEnum::CONTACTED]);
    // Closer example: opening Monday 19/10/2026 -> Wed 21, Fri 23, Tue 27.
    $timeline = [activity('2026-10-19 09:00', ProspectActivityTypeEnum::OPENING)];

    $first = $action->execute($prospect, $timeline, Carbon::parse('2026-10-20'));
    Assert::assertSame(ProspectFollowUpStateEnum::WAITING, $first->state);
    Assert::assertSame('2026-10-21', $first->dueOn?->toDateString());

    $timeline[] = activity('2026-10-21 09:00', ProspectActivityTypeEnum::FOLLOW_UP);
    Assert::assertSame('2026-10-23', $action->execute($prospect, $timeline, Carbon::parse('2026-10-23'))->dueOn?->toDateString());
    Assert::assertSame(ProspectFollowUpStateEnum::DUE, $action->execute($prospect, $timeline, Carbon::parse('2026-10-23'))->state);

    $timeline[] = activity('2026-10-23 09:00', ProspectActivityTypeEnum::FOLLOW_UP);
    Assert::assertSame('2026-10-27', $action->execute($prospect, $timeline, Carbon::parse('2026-10-24'))->dueOn?->toDateString());

    $timeline[] = activity('2026-10-27 09:00', ProspectActivityTypeEnum::FOLLOW_UP);
    Assert::assertSame(ProspectFollowUpStateEnum::STOPPED, $action->execute($prospect, $timeline, Carbon::parse('2026-10-30'))->state);
})->group('AI-PROSPECTING-FOLLOWUP');

test('a reply hands the turn to us and a refusal or a meeting stops the sequence', function (): void {
    $action = app(ComputeProspectFollowUpAction::class);
    $prospect = prospect(['stage' => ProspectStageEnum::REPLIED]);
    $opening = activity('2026-10-19 09:00', ProspectActivityTypeEnum::OPENING);

    $reply = activity('2026-10-20 10:00', ProspectActivityTypeEnum::REPLY, AiProspectActivity::IN, ProspectReplyIntentEnum::QUESTION);
    Assert::assertSame(ProspectFollowUpStateEnum::YOUR_TURN, $action->execute($prospect, [$opening, $reply], Carbon::parse('2026-10-20'))->state);

    $no = activity('2026-10-20 10:00', ProspectActivityTypeEnum::REPLY, AiProspectActivity::IN, ProspectReplyIntentEnum::NOT_INTERESTED);
    Assert::assertSame(ProspectFollowUpStateEnum::STOPPED, $action->execute($prospect, [$opening, $no], Carbon::parse('2026-10-20'))->state);

    Assert::assertSame(ProspectFollowUpStateEnum::BOOKED, $action->execute(prospect(['stage' => ProspectStageEnum::MEETING]), [$opening], Carbon::parse('2026-10-20'))->state);
    Assert::assertSame(ProspectFollowUpStateEnum::NOT_STARTED, $action->execute(prospect(), [], Carbon::parse('2026-10-20'))->state);
    Assert::assertSame(ProspectFollowUpStateEnum::STOPPED, $action->execute(prospect(['stage' => ProspectStageEnum::CONTACTED]), [$opening], Carbon::parse('2026-11-30'))->state);
})->group('AI-PROSPECTING-FOLLOWUP');

test('win-back waits 60 days after a loss, 180 after a competitor, and happens once', function (): void {
    $action = app(AssessProspectWinBackAction::class);
    $lost = prospect(['stage' => ProspectStageEnum::LOST, 'lost_reason' => 'Ci risentiamo più avanti, periodo pieno', 'stage_changed_at' => Carbon::parse('2026-09-01')]);

    Assert::assertSame(ProspectWinBackStateEnum::LATER, $action->execute($lost, [], Carbon::parse('2026-10-30'))->state);
    $ready = $action->execute($lost, [], Carbon::parse('2026-10-31'));
    Assert::assertSame(ProspectWinBackStateEnum::READY, $ready->state);
    Assert::assertSame('timing', $ready->kind);

    $competitor = prospect(['stage' => ProspectStageEnum::LOST, 'lost_reason' => 'Hanno scelto un altro fornitore', 'stage_changed_at' => Carbon::parse('2026-09-01')]);
    Assert::assertSame(ProspectWinBackStateEnum::LATER, $action->execute($competitor, [], Carbon::parse('2026-12-01'))->state);
    Assert::assertSame(ProspectWinBackStateEnum::READY, $action->execute($competitor, [], Carbon::parse('2027-02-28'))->state);

    $tried = [activity('2026-11-02 09:00', ProspectActivityTypeEnum::WIN_BACK)];
    Assert::assertSame(ProspectWinBackStateEnum::NEVER, $action->execute($lost, $tried, Carbon::parse('2027-06-01'))->state);

    $said = prospect(['stage' => ProspectStageEnum::LOST, 'lost_reason' => 'Ha risposto di no', 'stage_changed_at' => Carbon::parse('2026-01-01')]);
    Assert::assertSame(ProspectWinBackStateEnum::NEVER, $action->execute($said, [], Carbon::parse('2026-12-01'))->state);

    $revisit = prospect(['stage' => ProspectStageEnum::LOST, 'lost_reason' => 'budget', 'revisit_on' => Carbon::parse('2027-01-15'), 'stage_changed_at' => Carbon::parse('2026-01-01')]);
    Assert::assertSame(ProspectWinBackStateEnum::LATER, $action->execute($revisit, [], Carbon::parse('2027-01-14'))->state);
    Assert::assertSame(ProspectWinBackStateEnum::READY, $action->execute($revisit, [], Carbon::parse('2027-01-15'))->state);

    Assert::assertSame(ProspectWinBackStateEnum::SKIP, $action->execute(prospect(['stage' => ProspectStageEnum::WON]), [], Carbon::parse('2027-01-15'))->state);
    Assert::assertSame(ProspectWinBackStateEnum::NEVER, $action->execute(prospect(['is_suppressed' => true]), [], Carbon::parse('2027-01-15'))->state);
})->group('AI-PROSPECTING-WINBACK');

test('forecast weighs open deals of the month by stage and flags unhealthy ones', function (): void {
    $november = Carbon::parse('2026-11-01');
    $prospects = [
        prospect(['stage' => ProspectStageEnum::CONTRACT_SENT, 'deal_value' => 478800, 'expected_close_on' => '2026-11-20', 'stage_changed_at' => '2026-11-10']),
        prospect(['stage' => ProspectStageEnum::PROPOSAL, 'deal_value' => 300000, 'expected_close_on' => '2026-11-25', 'stage_changed_at' => '2026-11-10']),
        prospect(['stage' => ProspectStageEnum::MEETING, 'deal_value' => 100000, 'expected_close_on' => null, 'stage_changed_at' => '2026-11-10']),
        prospect(['stage' => ProspectStageEnum::WON, 'deal_value' => 250000, 'expected_close_on' => '2026-11-05']),
        prospect(['stage' => ProspectStageEnum::REPLIED, 'deal_value' => 50000, 'expected_close_on' => '2026-12-10', 'stage_changed_at' => '2026-10-01']),
    ];

    $result = app(ForecastProspectPipelineAction::class)->execute($prospects, $november, Carbon::parse('2026-11-12'));

    Assert::assertSame(478800, $result->commit);
    Assert::assertSame(778800, $result->best);
    Assert::assertSame((int) round(478800 * 0.8) + (int) round(300000 * 0.5), $result->likely);
    Assert::assertSame(250000, $result->won);
    Assert::assertFalse($result->scaled);
    Assert::assertSame(478800, $result->rows[0]['value']);
    $issues = array_column($result->health, 'issue');
    Assert::assertContains('Manca la data di chiusura prevista.', $issues);
    Assert::assertContains('Nessun contatto da almeno 14 giorni.', $issues);
})->group('AI-PROSPECTING-FORECAST');

test('forecast scales stage probabilities by the real win rate after ten closed deals', function (): void {
    $prospects = [prospect(['stage' => ProspectStageEnum::PROPOSAL, 'deal_value' => 100000, 'expected_close_on' => '2026-11-20', 'stage_changed_at' => '2026-11-10'])];
    foreach (range(1, 12) as $index) {
        $prospects[] = prospect(['stage' => $index <= 6 ? ProspectStageEnum::WON : ProspectStageEnum::LOST, 'lost_reason' => 'budget']);
    }

    $result = app(ForecastProspectPipelineAction::class)->execute($prospects, Carbon::parse('2026-11-01'), Carbon::parse('2026-11-12'));

    Assert::assertTrue($result->scaled);
    Assert::assertSame(0.5, $result->winRate);
    Assert::assertSame(0.95, $result->rows[0]['chance']);
})->group('AI-PROSPECTING-FORECAST');
