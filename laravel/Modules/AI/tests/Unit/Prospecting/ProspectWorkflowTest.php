<?php

declare(strict_types=1);

namespace Modules\AI\Tests\Unit\Prospecting;

use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use LogicException;
use Modules\AI\Actions\Prospecting\CheckProspectOutreachPermissionAction;
use Modules\AI\Actions\Prospecting\MoveProspectStageAction;
use Modules\AI\Actions\Prospecting\RecordProspectActivityAction;
use Modules\AI\Actions\Prospecting\RecordProspectConsentAction;
use Modules\AI\Actions\Prospecting\RecordProspectReplyAction;
use Modules\AI\Enums\ProspectActivityTypeEnum;
use Modules\AI\Enums\ProspectChannelEnum;
use Modules\AI\Enums\ProspectStageEnum;
use Modules\AI\Models\AiProspect;
use Modules\AI\Models\AiProspectActivity;
use Modules\AI\Models\AiProspectConsent;
use Modules\AI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Flusso con database: gate legale, registro append-only, effetti delle risposte. Nessun invio: il modulo registra
 * solo cio' che una persona ha approvato e mandato.
 */

function workflowProspect(string $domain): AiProspect
{
    config(['ai.prospecting.enabled' => true, 'ai.prospecting.outreach.open_channels' => [], 'ai.prospecting.outreach.daily_cap' => 50]);

    return AiProspect::query()->create([
        'workspace_id' => 'ws-flow',
        'public_id' => AiProspect::deterministicId($domain),
        'name' => 'Studio '.$domain,
        'domain' => $domain,
        'website' => 'https://'.$domain.'/',
        'country' => 'IT',
    ]);
}

test('a public business address is not a legal basis: email stays closed until consent is recorded', function (): void {
    $prospect = workflowProspect('gate-'.uniqid().'.it');
    $gate = app(CheckProspectOutreachPermissionAction::class);

    Assert::assertFalse($gate->execute($prospect, ProspectChannelEnum::EMAIL)->permitted);
    Assert::assertTrue($gate->execute($prospect, ProspectChannelEnum::NOTE)->permitted);

    app(RecordProspectConsentAction::class)->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, 'consent', 'Modulo contatti del 2 dicembre, casella spuntata', 'operatore-1');

    $allowed = $gate->execute($prospect, ProspectChannelEnum::EMAIL);
    Assert::assertTrue($allowed->permitted);
    Assert::assertSame('consent', $allowed->basis);
    Assert::assertFalse($gate->execute($prospect, ProspectChannelEnum::SMS)->permitted);
})->group('AI-PROSPECTING-CONSENT');

test('an outbound message needs an explicit yes, a legal basis and moves the prospect to contacted', function (): void {
    $prospect = workflowProspect('send-'.uniqid().'.it');
    $record = app(RecordProspectActivityAction::class);

    expect(fn () => $record->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, ProspectActivityTypeEnum::OPENING, 'Ciao', 'Testo', 'sì', 'op'))
        ->toThrow(ValidationException::class);

    app(RecordProspectConsentAction::class)->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, 'consent', 'Richiesta scritta', 'op');

    expect(fn () => $record->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, ProspectActivityTypeEnum::OPENING, 'Ciao', 'Testo', 'ok', 'op'))
        ->toThrow(ValidationException::class);
    expect(fn () => $record->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, ProspectActivityTypeEnum::OPENING, 'Ciao', '[da completare: name]', 'sì', 'op'))
        ->toThrow(ValidationException::class);

    $activity = $record->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, ProspectActivityTypeEnum::OPENING, 'Ciao', 'Testo', 'sì', 'op');

    Assert::assertSame('op', $activity->approved_by);
    Assert::assertSame(ProspectStageEnum::CONTACTED, $prospect->refresh()->stage);
    expect(fn () => $record->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, ProspectActivityTypeEnum::OPENING, 'Ciao', 'Testo', 'sì', 'op'))
        ->toThrow(ValidationException::class);
})->group('AI-PROSPECTING-ACTIVITY');

test('the activity log is append-only and refuses unapproved outbound messages', function (): void {
    $prospect = workflowProspect('log-'.uniqid().'.it');

    expect(fn () => AiProspectActivity::query()->create([
        'workspace_id' => 'ws-flow', 'ai_prospect_id' => $prospect->id, 'occurred_at' => Carbon::now(),
        'channel' => ProspectChannelEnum::EMAIL, 'type' => ProspectActivityTypeEnum::OPENING, 'direction' => AiProspectActivity::OUT,
    ]))->toThrow(LogicException::class);

    $note = AiProspectActivity::query()->create([
        'workspace_id' => 'ws-flow', 'ai_prospect_id' => $prospect->id, 'occurred_at' => Carbon::now(),
        'channel' => ProspectChannelEnum::NOTE, 'type' => ProspectActivityTypeEnum::NOTE, 'body' => 'Chiamare dopo le 15',
    ]);

    expect(fn () => $note->update(['body' => 'cambiato']))->toThrow(LogicException::class);
    expect(fn () => $note->delete())->toThrow(LogicException::class);
})->group('AI-PROSPECTING-ACTIVITY');

test('an opt-out reply suppresses the company and revokes every consent', function (): void {
    $prospect = workflowProspect('optout-'.uniqid().'.it');
    app(RecordProspectConsentAction::class)->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, 'consent', 'Richiesta scritta', 'op');

    $reply = app(RecordProspectReplyAction::class)->execute('ws-flow', $prospect->id, ProspectChannelEnum::EMAIL, 'Cancellatemi dalla lista, grazie');

    Assert::assertSame('unsubscribe', $reply->intent?->value);
    $prospect->refresh();
    Assert::assertTrue($prospect->is_suppressed);
    Assert::assertSame(ProspectStageEnum::REJECTED, $prospect->stage);
    Assert::assertNotNull(AiProspectConsent::query()->where('public_id', $prospect->public_id)->value('revoked_at'));
    Assert::assertFalse(app(CheckProspectOutreachPermissionAction::class)->execute($prospect, ProspectChannelEnum::EMAIL)->permitted);
})->group('AI-PROSPECTING-REPLY');

test('a clear no closes the deal as lost and a question hands the turn to us', function (): void {
    $no = workflowProspect('no-'.uniqid().'.it');
    app(RecordProspectReplyAction::class)->execute('ws-flow', $no->id, ProspectChannelEnum::EMAIL, 'No grazie, non ci interessa');
    Assert::assertSame(ProspectStageEnum::LOST, $no->refresh()->stage);
    Assert::assertSame('Ha risposto di no', $no->lost_reason);

    $question = workflowProspect('q-'.uniqid().'.it');
    app(RecordProspectReplyAction::class)->execute('ws-flow', $question->id, ProspectChannelEnum::EMAIL, 'Quanto costa?');
    Assert::assertSame(ProspectStageEnum::REPLIED, $question->refresh()->stage);
})->group('AI-PROSPECTING-REPLY');

test('lost needs a reason and automatic moves never go backwards or decide for a person', function (): void {
    $prospect = workflowProspect('stage-'.uniqid().'.it');
    $move = app(MoveProspectStageAction::class);

    expect(fn () => $move->execute($prospect, ProspectStageEnum::LOST))->toThrow(ValidationException::class);

    $move->execute($prospect, ProspectStageEnum::MEETING, by: 'op');
    $move->execute($prospect, ProspectStageEnum::REPLIED, automatic: true);
    $move->execute($prospect, ProspectStageEnum::WON, automatic: true);
    Assert::assertSame(ProspectStageEnum::MEETING, $prospect->refresh()->stage);

    $move->execute($prospect, ProspectStageEnum::WON, by: 'op');
    Assert::assertSame(ProspectStageEnum::WON, $prospect->refresh()->stage);
    Assert::assertSame(2, AiProspectActivity::query()->where('ai_prospect_id', $prospect->id)->where('type', 'stage')->count());
})->group('AI-PROSPECTING-STAGE');
