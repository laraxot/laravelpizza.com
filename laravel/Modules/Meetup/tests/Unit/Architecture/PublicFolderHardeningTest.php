<?php

declare(strict_types=1);

/*
 * Regole del web server e file pubblici verificati dall'audit dal vivo: docs/audit/front-office-verifica-dal-vivo.md
 */
test('the web server compresses javascript with the type Apache really sends', function (): void {
    $htaccess = (string) file_get_contents(dirname(__DIR__, 6).'/public_html/.htaccess');

    expect(preg_match_all('/AddOutputFilterByType (?:BROTLI_COMPRESS|DEFLATE)[^\n]*(?:\\\\\n[^\n]*)*text\/javascript/', $htaccess))->toBe(2);
});

test('the web server forbids framing, plugins and foreign base urls', function (): void {
    $htaccess = (string) file_get_contents(dirname(__DIR__, 6).'/public_html/.htaccess');

    expect($htaccess)->toContain("frame-ancestors 'self'")->toContain("base-uri 'self'")->toContain("object-src 'none'");
});

test('security.txt tells how to report a vulnerability and is not expired', function (): void {
    $text = (string) file_get_contents(dirname(__DIR__, 6).'/public_html/.well-known/security.txt');

    expect($text)->toMatch('/^Contact: https:\/\//m')
        ->and(preg_match('/^Expires: (.+)$/m', $text, $match))->toBe(1)
        ->and(strtotime(trim($match[1] ?? '')))->toBeGreaterThan(time(), 'Rinnovare Expires in public_html/.well-known/security.txt');
});

test('the theme public folder has no static html page', function (): void {
    expect(glob(dirname(__DIR__, 5).'/Themes/*/public/*.html') ?: [])->toBe([]);
});
