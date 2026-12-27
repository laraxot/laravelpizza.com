<?php

declare(strict_types=1);
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Event;
use Modules\Xot\Actions\Query\StartQueryLogAction;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('start query log action listens to executed queries', function (): void {
    // Prima il test eseguiva una query e accettava qualunque esito (nessuna asserzione): verifica invece il contratto,
    // cioe' che l'Action registri un ascoltatore di QueryExecuted.
    $before = count(Event::getListeners(QueryExecuted::class));

    app(StartQueryLogAction::class)->execute();

    Assert::assertCount($before + 1, Event::getListeners(QueryExecuted::class));
});
