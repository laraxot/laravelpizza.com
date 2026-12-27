<?php

declare(strict_types=1);

namespace Modules\Seo\Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Modules\Seo\Actions\IndexNow\SubmitIndexNowAction;
use Modules\Seo\Actions\Outreach\DraftOutreachEmailAction;
use Modules\Seo\Actions\Sitemap\BuildSitemapAction;
use Modules\Seo\Actions\Social\DraftSocialPostsAction;
use Modules\Seo\Actions\Social\PublishSocialPostAction;
use Modules\Seo\Contracts\SitemapLocalizedPathsContract;
use Modules\Seo\Models\OutreachContact;
use Modules\Seo\Models\SocialPost;
use Modules\Seo\Tests\TestCase;
use Modules\Xot\Database\Migrations\XotBaseMigration;
use PHPUnit\Framework\Assert;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * Promozione senza spam (story Modules/Seo/docs/stories/promotion-without-spam.story.md): IndexNow, sitemap per
 * lingua, bozze AI dei post per i canali ufficiali, bozze AI delle email di outreach. Nessuna chiamata vera.
 */

beforeEach(function (): void {
    foreach (['social_posts' => '2026_11_19_000001_create_social_posts_table.php', 'outreach_contacts' => '2026_11_19_000002_create_outreach_contacts_table.php'] as $table => $file) {
        if (! Schema::connection('seo')->hasTable($table)) {
            $migration = require module_path('Seo', 'database/migrations/'.$file);
            // le migration del modulo sono classi anonime: up() non e' dichiarato nella base astratta
            Assert::assertInstanceOf(XotBaseMigration::class, $migration);
            Assert::assertTrue(method_exists($migration, 'up'));
            $migration->up();
        }
    }
    config([
        'ai.ai.default_provider' => 'openrouter',
        'ai.ai.fallback_providers' => [],
        'ai.ai.providers.openrouter.base_url' => 'https://openrouter.test/api/v1',
        'ai.ai.providers.openrouter.api_key' => 'chiave-di-prova',
        'ai.ai.providers.openrouter.models' => ['vendor/modello'],
    ]);
});

/**
 * @param  array<string, mixed>  $data
 */
function seoFakeAi(array $data): void
{
    Http::fake(['openrouter.test/*' => Http::response([
        'model' => 'vendor/modello',
        'choices' => [['message' => ['content' => json_encode($data)]]],
    ])]);
}

it('IndexNow sends nothing without a key', function (): void {
    config(['seo.config.indexnow.key' => null]);
    Http::fake();

    Assert::assertSame(0, app(SubmitIndexNowAction::class)->execute(['https://predict.example/it/predicts/x'])['submitted']);
    Http::assertNothingSent();
    $this->get('/indexnow.txt')->assertNotFound();
});

it('IndexNow sends only the URLs of this host, with the public key file', function (): void {
    config(['seo.config.indexnow.key' => 'chiave-indexnow-1234', 'seo.config.indexnow.endpoint' => 'https://indexnow.test/indexnow']);
    URL::useOrigin('https://predict.example');
    Http::fake(['indexnow.test/*' => Http::response('', 202)]);

    $sent = app(SubmitIndexNowAction::class)->execute([
        'https://predict.example/it/predicts/a',
        'https://predict.example/en/predicts/a',
        'https://altro.example/spam',
    ]);

    Assert::assertSame(2, $sent['submitted']);
    Http::assertSent(static fn (Request $r): bool => $r['host'] === 'predict.example'
        && $r['key'] === 'chiave-indexnow-1234'
        && $r['keyLocation'] === 'https://predict.example/indexnow.txt'
        && $r['urlList'] === ['https://predict.example/it/predicts/a', 'https://predict.example/en/predicts/a']);
    $this->get('/indexnow.txt')->assertOk()->assertSeeText('chiave-indexnow-1234');
});

it('lists a module page only in the languages it is written in', function (): void {
    app()->instance('seo-test-localized-source', new class implements SitemapLocalizedPathsContract
    {
        public function execute(): array
        {
            return ['prova/solo-italiano'];
        }

        public function writtenLocales(): array
        {
            return ['prova/solo-italiano' => ['it']];
        }
    });
    app()->tag(['seo-test-localized-source'], SitemapLocalizedPathsContract::TAG);

    $xml = app(BuildSitemapAction::class)->execute();

    Assert::assertStringContainsString('/it/prova/solo-italiano</loc>', $xml);
    Assert::assertStringNotContainsString('/en/prova/solo-italiano', $xml);
    Assert::assertStringNotContainsString('/de/prova/solo-italiano', $xml);
});

it('drafts one post per channel, never twice for the same content, and never publishes by itself', function (): void {
    seoFakeAi(['telegram' => 'Testo per Telegram', 'x' => 'Testo per X #Prova']);
    $source = new SocialPost(['channel' => 'telegram', 'text' => 'sorgente finta']);
    $source->save();

    $posts = app(DraftSocialPostsAction::class)->execute('Titolo', 'Sommario', 'https://predict.example/it/reports/r', $source, ['telegram', 'x']);
    $again = app(DraftSocialPostsAction::class)->execute('Titolo', 'Sommario', 'https://predict.example/it/reports/r', $source, ['telegram', 'x']);

    Assert::assertCount(2, $posts);
    Assert::assertSame([], $again);
    Assert::assertSame(['Testo per Telegram', 'Testo per X #Prova'], array_map(static fn (SocialPost $p): string => $p->text, $posts));
    foreach ($posts as $post) {
        Assert::assertSame(SocialPost::STATUS_DRAFT, $post->status);
    }
});

it('opens X with the text ready and marks it published only when a person says so', function (): void {
    $post = SocialPost::query()->create(['channel' => 'x', 'text' => 'Il Milan sale', 'url' => 'https://predict.example/it/reports/r', 'status' => SocialPost::STATUS_DRAFT]);

    $share = app(PublishSocialPostAction::class)->shareUrl($post);

    Assert::assertIsString($share);
    Assert::assertStringStartsWith('https://twitter.com/intent/tweet?', $share);
    Assert::assertStringContainsString('text=Il%20Milan%20sale', $share);
    Assert::assertSame(SocialPost::STATUS_DRAFT, $post->refresh()->status);

    app(PublishSocialPostAction::class)->markPublished($post);
    Assert::assertSame(SocialPost::STATUS_PUBLISHED, $post->refresh()->status);
});

it('marks a Telegram post as failed when the channel is not configured', function (): void {
    config(['seo.config.social.telegram_chat_id' => null]);
    $post = SocialPost::query()->create(['channel' => 'telegram', 'text' => 'Ciao', 'status' => SocialPost::STATUS_DRAFT]);

    $result = app(PublishSocialPostAction::class)->execute($post);

    Assert::assertSame(SocialPost::STATUS_FAILED, $result->status);
    Assert::assertStringContainsString('SEO_TELEGRAM_CHAT_ID', (string) $result->error);
});

it('drafts the outreach email with AI and prepares a mailto, without sending anything', function (): void {
    seoFakeAi(['subject' => 'Dati sulla settimana', 'body' => "Gentile redazione,\nvi segnalo i dati: https://predict.example/it/reports/r\nMarco"]);
    $contact = OutreachContact::query()->create(['name' => 'Redazione', 'email' => 'redazione@blog.example', 'status' => 'new', 'pitch_url' => 'https://predict.example/it/reports/r']);

    app(DraftOutreachEmailAction::class)->execute($contact, 'Report', 'Sommario', 'Marco');

    Assert::assertSame('drafted', $contact->status);
    $mailto = $contact->mailtoUrl();
    Assert::assertIsString($mailto);
    Assert::assertStringStartsWith('mailto:redazione%40blog.example?subject=Dati%20sulla%20settimana', $mailto);
    Http::assertSentCount(1);
});
