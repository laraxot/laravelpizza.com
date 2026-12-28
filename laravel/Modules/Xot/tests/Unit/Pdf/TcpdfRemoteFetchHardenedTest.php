<?php

declare(strict_types=1);

use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/*
 * TCPDF 6 seguiva i redirect delle risorse remote (SSRF, GHSA-w76r-cf73-c2vx): XotServiceProvider definisce
 * K_CURLOPTS prima che TCPDF venga caricato (tcpdf_autoconfig.php la definisce solo se manca, quindi resta la nostra).
 *
 * @see Modules/Xot/docs/tcpdf-security.md
 */
it('defines K_CURLOPTS without redirects and only for http(s)', function (): void {
    expect(defined('K_CURLOPTS'))->toBeTrue();

    /** @var array<int, bool|int> $options */
    $options = constant('K_CURLOPTS');

    expect($options[CURLOPT_FOLLOWLOCATION] ?? null)->toBeFalse()
        ->and($options[CURLOPT_MAXREDIRS] ?? null)->toBe(0)
        ->and($options[CURLOPT_PROTOCOLS] ?? null)->toBe(CURLPROTO_HTTPS | CURLPROTO_HTTP);
});
