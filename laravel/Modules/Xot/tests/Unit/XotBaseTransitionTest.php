<?php

declare(strict_types=1);
use Modules\Notify\Datas\RecordNotificationData;
use Modules\User\Database\Factories\UserFactory;
use Modules\Xot\States\Transitions\XotBaseTransition;
use Modules\Xot\Tests\Fixtures\XotBaseTransitionFixture;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

describe('XotBaseTransition', function (): void {
    it('can be instantiated', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertInstanceOf(XotBaseTransition::class, $transition);
    });

    it('has static name property', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertTrue(property_exists($transition, 'name'));
    });

    it('has record property', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertTrue((new ReflectionObject($transition))->hasProperty('record'));
    });

    it('can get record', function (): void {
        [$record, $transition] = XotBaseTransitionFixture::make();

        Assert::assertSame($record, $transition->record);
    });

    it('has sendNotifications method', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertTrue((new ReflectionObject($transition))->hasMethod('sendNotifications'));
    });

    it('can send notifications without errors', function (): void {
        $record = UserFactory::new()->createOne();

        $transition = new class($record) extends XotBaseTransition
        {
            public static string $name = 'test_transition';

            /** @var list<RecordNotificationData> */
            public array $sent = [];

            public function sendRecipientNotification(RecordNotificationData $recipient, array $data): void
            {
                $this->sent[] = $recipient;
            }
        };

        $transition->sendNotifications();

        // Ogni destinatario dichiarato riceve una notifica, nessuno in piu'
        Assert::assertCount(count($transition->getNotificationRecipients()), $transition->sent);
    });

    it('has getNotificationRecipients method', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertTrue((new ReflectionObject($transition))->hasMethod('getNotificationRecipients'));
    });

    it('returns correct notification recipients structure', function (): void {
        $record = UserFactory::new()->createOne();

        $transition = new class($record) extends XotBaseTransition
        {
            public static string $name = 'test_transition';
        };

        $recipients = $transition->getNotificationRecipients();

        Assert::assertArrayHasKey('me_mail', $recipients);
        Assert::assertInstanceOf(RecordNotificationData::class, $recipients['me_mail']);
    });

    it('has sendRecipientNotification method', function (): void {
        [, $transition] = XotBaseTransitionFixture::make();

        Assert::assertTrue((new ReflectionObject($transition))->hasMethod('sendRecipientNotification'));
    });

    it('processes recipients correctly in sendNotifications', function (): void {
        $record = UserFactory::new()->createOne();

        $transition = new class($record) extends XotBaseTransition
        {
            public static string $name = 'test_mixed_transition';

            /**
             * @return array<string, RecordNotificationData>
             */
            public function getNotificationRecipients(): array
            {
                return [
                    'valid_recipient' => RecordNotificationData::from(['record' => $this->record, 'channel' => 'mail']),
                ];
            }

            /** @var list<RecordNotificationData> */
            public array $sent = [];

            public function sendRecipientNotification(RecordNotificationData $recipient, array $data): void
            {
                $this->sent[] = $recipient;
            }
        };

        $transition->sendNotifications();

        Assert::assertCount(1, $transition->sent);
        Assert::assertSame('mail', $transition->sent[0]->channel);
    });
});
